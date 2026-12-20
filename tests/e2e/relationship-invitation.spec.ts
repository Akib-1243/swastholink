import { expect, test } from "@playwright/test"
import type { APIRequestContext, BrowserContext } from "@playwright/test"

const origin = process.env.TEST_ORIGIN || "http://localhost:3000"
if (!["http://localhost:3000"].includes(origin)) {
  throw new Error("Use only a disposable local synthetic-data test stack")
}

const api = origin + "/api/v1"
const mailpit = process.env.MAILPIT_URL || "http://127.0.0.1:8025"

/**
 * The verification link for an address, read from the local mail sink.
 *
 * The link is what a person clicks, so the journey is exercised the way it
 * is really taken.
 */
async function verificationLink(email: string, attempt = 0): Promise<string> {
  const response = await fetch(
    mailpit + "/api/v1/search?query=" + encodeURIComponent(email)
  )
  const body = (await response.json()) as {
    messages?: Array<{ To?: Array<{ Address?: string }>; ID?: string }>
  }
  const message = body.messages?.find((candidate) =>
    candidate.To?.some((recipient) => recipient.Address === email)
  )

  if (!message?.ID) {
    if (attempt >= 10) {
      throw new Error("No verification message arrived for " + email)
    }
    await new Promise((resolve) => setTimeout(resolve, 500))
    return verificationLink(email, attempt + 1)
  }

  const detail = await fetch(mailpit + "/api/v1/message/" + message.ID)
  const raw = (await detail.json()) as { Text?: string }
  const match = (raw.Text ?? "").match(
    /http:\/\/localhost:3000\/account\/verify-email\?[^\s)<>]+/
  )
  if (!match) {
    throw new Error("The verification message carried no link")
  }

  return match[0]
}

/**
 * A signed-in synthetic session in its own browser context.
 *
 * Each account gets its own context, so the sessions never share a cookie jar
 * and the invitee is a genuinely different account from the patient.
 */
async function signIn(
  context: BrowserContext,
  name: string,
  email: string
): Promise<{ userId: string }> {
  const request = await context.request
  const challenge = await request.get(api + "/auth/csrf")
  const token = (await challenge.json()).token

  const registration = await request.post(api + "/auth/register", {
    headers: {
      Origin: origin,
      "X-CSRF-TOKEN": token,
      Accept: "application/json",
    },
    data: {
      name,
      email,
      password: "Synthetic-Password-1!",
      password_confirmation: "Synthetic-Password-1!",
    },
  })
  expect(registration.status()).toBe(200)

  const session = await registration.json()

  // The invitation may only be answered by an account with a verified email,
  // so the account is verified the way a person would.
  const resend = await request.post(api + "/auth/email/resend", {
    headers: {
      Origin: origin,
      "X-CSRF-TOKEN": await csrf(request),
      Accept: "application/json",
    },
    data: {},
  })
  expect([202, 200]).toContain(resend.status())

  const link = await verificationLink(email)
  const verification = Object.fromEntries(new URL(link).searchParams)
  const verified = await request.post(api + "/auth/email/verify", {
    headers: {
      Origin: origin,
      "X-CSRF-TOKEN": await csrf(request),
      Accept: "application/json",
    },
    data: verification,
  })
  expect(verified.status()).toBe(200)

  return { userId: String(session.identity.id) }
}

/** A fresh CSRF token for the session in this context. */
async function csrf(request: APIRequestContext): Promise<string> {
  const response = await request.get(api + "/auth/csrf")

  return (await response.json()).token
}

test("a patient sends a relationship invitation and the named invitee accepts it", async ({
  browser,
}) => {
  const patientContext = await browser.newContext()
  const inviteeContext = await browser.newContext()
  const strangerContext = await browser.newContext()

  try {
    const patient = await signIn(
      patientContext,
      "Synthetic Patient",
      crypto.randomUUID() + "@example.test"
    )
    const invitee = await signIn(
      inviteeContext,
      "Synthetic Invitee",
      crypto.randomUUID() + "@example.test"
    )
    await signIn(
      strangerContext,
      "Synthetic Stranger",
      crypto.randomUUID() + "@example.test"
    )

    const patientRequest = patientContext.request
    const patientHeaders = {
      Origin: origin,
      "X-CSRF-TOKEN": await csrf(patientRequest),
      Accept: "application/json",
    }

    // The patient enrols, so a relationship can name them.
    const enrolment = await patientRequest.post(api + "/patients", {
      headers: patientHeaders,
      data: {
        displayName: "Synthetic Patient",
        birthDate: "1990-05-01",
        administrativeGender: "female",
      },
    })
    expect(enrolment.status()).toBe(201)

    const member = await patientRequest.post(api + "/family-members", {
      headers: patientHeaders,
      data: { displayName: "Synthetic Invitee", relationshipType: "guardian" },
    })
    expect(member.status()).toBe(201)

    // The invitation names the existing account.
    const invitation = await patientRequest.post(
      api + "/patient-relationships",
      {
        headers: patientHeaders,
        data: {
          familyMemberId: (await member.json()).id,
          delegateUserId: Number(invitee.userId),
          relationshipType: "guardian",
          validFrom: "2026-01-01T00:00:00Z",
        },
      }
    )
    expect(invitation.status()).toBe(201)
    const invitationBody = await invitation.json()
    expect(invitationBody.status).toBe("pending")
    expect(invitationBody.invitationSentAt).toBeTruthy()
    expect(invitationBody.expiresAt).toBeTruthy()
    expect(invitationBody.version).toBe(1)

    // An account that is not named on it may not answer it.
    const strangerRequest = strangerContext.request
    const stranger = await strangerRequest.post(
      api + "/patient-relationships/" + invitationBody.id + "/accept",
      {
        headers: {
          Origin: origin,
          "X-CSRF-TOKEN": await csrf(strangerRequest),
          Accept: "application/json",
        },
        data: { version: 1 },
      }
    )
    expect(stranger.status()).toBe(404)

    // The named invitee accepts it.
    const inviteeRequest = inviteeContext.request
    const inviteeHeaders = {
      Origin: origin,
      "X-CSRF-TOKEN": await csrf(inviteeRequest),
      Accept: "application/json",
    }
    const accepted = await inviteeRequest.post(
      api + "/patient-relationships/" + invitationBody.id + "/accept",
      { headers: inviteeHeaders, data: { version: 1 } }
    )
    expect(accepted.status()).toBe(200)
    const acceptedBody = await accepted.json()
    expect(acceptedBody.status).toBe("accepted")
    expect(acceptedBody.acceptedAt).toBeTruthy()
    expect(acceptedBody.version).toBe(2)

    // The decision stands. The opposite decision is refused, and a retry of the
    // same decision is idempotent.
    const declined = await inviteeRequest.post(
      api + "/patient-relationships/" + invitationBody.id + "/decline",
      { headers: inviteeHeaders, data: { version: 2 } }
    )
    expect(declined.status()).toBe(409)

    const retried = await inviteeRequest.post(
      api + "/patient-relationships/" + invitationBody.id + "/accept",
      { headers: inviteeHeaders, data: { version: 1 } }
    )
    expect(retried.status()).toBe(200)
    expect((await retried.json()).status).toBe("accepted")

    // The acceptance granted the invitee nothing on the patient's records.
    const inviteeList = await inviteeRequest.get(api + "/patient-relationships")
    expect(inviteeList.status()).toBe(403)
    const inviteeFamily = await inviteeRequest.get(api + "/family-members")
    expect(inviteeFamily.status()).toBe(403)

    // The patient sees their own relationship list, with the acceptance on it.
    const list = await patientRequest.get(api + "/patient-relationships")
    expect(list.status()).toBe(200)
    const rows = (await list.json()).data
    expect(rows.length).toBe(1)
    expect(rows[0].status).toBe("accepted")

    // The patient sees the history through the status filter.
    const declinedFilter = await patientRequest.get(
      api + "/patient-relationships?status=declined"
    )
    expect(declinedFilter.status()).toBe(200)
    expect((await declinedFilter.json()).data.length).toBe(0)

    // A pending invitation is found by the pending filter and not by the
    // expired filter, because that is the status the API reports for it.
    const pendingFilter = await patientRequest.get(
      api + "/patient-relationships?status=pending"
    )
    expect(pendingFilter.status()).toBe(200)
    expect((await pendingFilter.json()).data.length).toBe(0)

    const expiredFilter = await patientRequest.get(
      api + "/patient-relationships?status=expired"
    )
    expect(expiredFilter.status()).toBe(200)
    expect((await expiredFilter.json()).data.length).toBe(0)

    // The patient may withdraw a pending invitation, and a withdrawn invitation
    // cannot be answered.
    const second = await patientRequest.post(api + "/patient-relationships", {
      headers: patientHeaders,
      data: {
        familyMemberId: (await member.json()).id,
        delegateUserId: Number(invitee.userId),
        relationshipType: "guardian",
        validFrom: "2026-01-01T00:00:00Z",
      },
    })
    expect(second.status()).toBe(201)
    const secondBody = await second.json()

    // A withdrawal carries the version the patient read. A stale version is
    // refused, and the invitation stays answerable until a fresh one is sent.
    const staleWithdrawal = await patientRequest.post(
      api + "/patient-relationships/" + secondBody.id + "/revoke",
      { headers: patientHeaders, data: { version: 99 } }
    )
    expect(staleWithdrawal.status()).toBe(409)

    const revoked = await patientRequest.post(
      api + "/patient-relationships/" + secondBody.id + "/revoke",
      { headers: patientHeaders, data: { version: secondBody.version } }
    )
    expect(revoked.status()).toBe(200)
    expect((await revoked.json()).status).toBe("revoked")

    // The withdrawal is idempotent, so a retry does not fail and the version
    // moves once.
    const retriedWithdrawal = await patientRequest.post(
      api + "/patient-relationships/" + secondBody.id + "/revoke",
      { headers: patientHeaders, data: { version: secondBody.version } }
    )
    expect(retriedWithdrawal.status()).toBe(200)
    expect((await retriedWithdrawal.json()).version).toBe(
      secondBody.version + 1
    )

    const answerRevoked = await inviteeRequest.post(
      api + "/patient-relationships/" + secondBody.id + "/accept",
      { headers: inviteeHeaders, data: { version: 1 } }
    )
    expect(answerRevoked.status()).toBe(409)

    // The withdrawn invitation stays in the history.
    const revokedFilter = await patientRequest.get(
      api + "/patient-relationships?status=revoked"
    )
    expect(revokedFilter.status()).toBe(200)
    const revokedRows = (await revokedFilter.json()).data
    expect(revokedRows.length).toBe(1)
    expect(revokedRows[0].id).toBe(secondBody.id)
  } finally {
    await patientContext.close()
    await inviteeContext.close()
    await strangerContext.close()
  }
})
