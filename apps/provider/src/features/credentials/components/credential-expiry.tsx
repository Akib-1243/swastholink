"use client"

import { Button } from "@swastholink/ui/components/button"
import { useProfessionalCredentials } from "../hooks/use-professional-credentials"

/** How far ahead a lapse should be seen. Matches the recommended PR-D3 default. */
const WARNING_DAYS = 60

const DAY_MS = 24 * 60 * 60 * 1000

function daysUntil(expiresOn: string): number {
  const expiry = new Date(`${expiresOn}T23:59:59Z`)

  if (Number.isNaN(expiry.getTime())) {
    return Number.NaN
  }

  return Math.ceil((expiry.getTime() - Date.now()) / DAY_MS)
}

function prettyDate(expiresOn: string): string {
  const date = new Date(`${expiresOn}T00:00:00Z`)

  if (Number.isNaN(date.getTime())) {
    return expiresOn
  }

  return date.toLocaleDateString("en-GB", {
    timeZone: "Asia/Dhaka",
    dateStyle: "medium",
  })
}

interface Lapsing {
  readonly id: string
  readonly issuer: string
  readonly identifier: string
  readonly expiresOn: string
  readonly days: number
}

/**
 * How long each credential has left, and what happens when it runs out.
 *
 * A verified credential whose `expires_on` has passed stops producing a public
 * profile on the very next request — `VerifiedProfessionalQuery::published()`
 * filters on today's date, and `ProfessionalCredential::current()` enforces the
 * same rule. Nothing warns the professional, so a practice can disappear from the
 * directory without anyone being told. This panel is that warning.
 */
export function CredentialExpiry() {
  const credentials = useProfessionalCredentials()

  if (credentials.isPending) {
    return null
  }

  if (credentials.isError) {
    return null
  }

  const lapsing: Lapsing[] = []

  for (const credential of credentials.data.data) {
    if (credential.expiresOn === null) {
      continue
    }

    const days = daysUntil(credential.expiresOn)

    if (Number.isNaN(days) || days > WARNING_DAYS) {
      continue
    }

    if (credential.status === "revoked") {
      continue
    }

    lapsing.push({
      id: credential.id,
      issuer: credential.issuer,
      identifier: credential.identifier,
      expiresOn: credential.expiresOn,
      days,
    })
  }

  if (lapsing.length === 0) {
    return null
  }

  lapsing.sort((a, b) => a.days - b.days)

  const expired = lapsing.filter((item) => item.days < 0)

  return (
    <div
      className={
        expired.length > 0
          ? "space-y-3 rounded-md border border-destructive/50 p-5"
          : "space-y-3 rounded-md border border-border p-5"
      }
    >
      <div className="space-y-1">
        <h2 className="text-sm font-semibold">
          {expired.length > 0
            ? expired.length === 1
              ? "A credential has expired"
              : `${expired.length} credentials have expired`
            : "A credential expires soon"}
        </h2>
        <p className="text-sm text-muted-foreground">
          A lapsed licence stops your profile appearing in the public directory
          on the next request, because publication is checked against
          today&rsquo;s date. Renew it before the date below and submit the new
          one.
        </p>
      </div>

      <ul className="space-y-2">
        {lapsing.map((item) => (
          <li
            key={item.id}
            className="rounded-md border border-border bg-card p-4"
          >
            <div className="flex flex-wrap items-baseline justify-between gap-2">
              <p className="text-sm font-semibold">
                {item.issuer} · {item.identifier}
              </p>
              <span
                className={
                  item.days < 0
                    ? "rounded-full border border-destructive/50 px-2 py-0.5 text-xs text-destructive"
                    : "rounded-full border border-border px-2 py-0.5 text-xs"
                }
              >
                {item.days < 0
                  ? `Expired ${Math.abs(item.days)} day${Math.abs(item.days) === 1 ? "" : "s"} ago`
                  : `${item.days} day${item.days === 1 ? "" : "s"} left`}
              </span>
            </div>
            <p className="mt-1 text-xs text-muted-foreground">
              Expires {prettyDate(item.expiresOn)}
            </p>
          </li>
        ))}
      </ul>

      <p className="text-xs text-muted-foreground">
        Add the renewed credential below and submit it for review. An expired
        credential cannot be approved, and it cannot be resubmitted — a new one
        replaces it.
      </p>
    </div>
  )
}

/** The same warning as a plain line, for the practice hub. */
export function CredentialExpirySummary() {
  const credentials = useProfessionalCredentials()

  if (!credentials.isSuccess) {
    return null
  }

  const soon = credentials.data.data.filter((credential) => {
    if (credential.expiresOn === null || credential.status === "revoked") {
      return false
    }

    const days = daysUntil(credential.expiresOn)

    return !Number.isNaN(days) && days <= WARNING_DAYS
  })

  if (soon.length === 0) {
    return null
  }

  return (
    <Button variant="outline" className="w-full justify-start" disabled>
      {soon.length === 1
        ? "1 credential needs renewing"
        : `${soon.length} credentials need renewing`}
    </Button>
  )
}
