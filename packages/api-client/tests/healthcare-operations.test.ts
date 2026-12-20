import { createClient } from "../src"
import { describe, expect, it } from "vitest"

/**
 * The HealthcareOperations endpoints of the api-client.
 *
 * These calls carry the version a record was read at, so the server can
 * refuse a change that would overwrite someone else's work.
 */
describe("healthcare operations endpoints", () => {
  const VISIT_ID = "00000000-0000-4000-8000-000000000001"
  const STAY_ID = "00000000-0000-4000-8000-000000000002"
  const ADMISSION_ID = "00000000-0000-4000-8000-000000000003"
  const SUMMARY_ID = "00000000-0000-4000-8000-000000000004"
  const TRANSFER_ID = "00000000-0000-4000-8000-000000000005"
  const TICKET_ID = "00000000-0000-4000-8000-000000000006"
  const BED_ID = "00000000-0000-4000-8000-000000000007"
  const WARD_ID = "00000000-0000-4000-8000-000000000008"
  const NOTE_ID = "00000000-0000-4000-8000-000000000009"
  const EMERGENCY_ID = "00000000-0000-4000-8000-00000000000a"
  const CRITICAL_ID = "00000000-0000-4000-8000-00000000000b"
  const BOOKING_ID = "00000000-0000-4000-8000-00000000000c"
  const ROOM_ID = "00000000-0000-4000-8000-00000000000d"
  const BLOOD_REQUEST_ID = "00000000-0000-4000-8000-00000000000e"
  const BLOOD_UNIT_ID = "00000000-0000-4000-8000-00000000000f"
  const CROSSMATCH_ID = "00000000-0000-4000-8000-000000000010"

  it("starts, completes and cancels an outpatient visit", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        seen.push(`${init?.method ?? "GET"} ${String(url)}`)

        return Response.json({ id: VISIT_ID, version: 2, status: "completed" })
      },
    })

    await client.healthcareOperations.outpatientVisits.start(VISIT_ID, 1)
    await client.healthcareOperations.outpatientVisits.complete(
      VISIT_ID,
      2,
      "home"
    )
    await client.healthcareOperations.outpatientVisits.cancel(VISIT_ID, 1)

    expect(seen).toEqual([
      `POST https://example.test/api/v1/healthcare-operations/outpatient-management/${VISIT_ID}/start`,
      `POST https://example.test/api/v1/healthcare-operations/outpatient-management/${VISIT_ID}/complete`,
      `POST https://example.test/api/v1/healthcare-operations/outpatient-management/${VISIT_ID}/cancel`,
    ])
  })

  it("sends the version a visit change was read at", async () => {
    let body: unknown = null
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (_url, init) => {
        body = JSON.parse(String(init?.body))

        return Response.json({
          id: VISIT_ID,
          version: 2,
          status: "in_progress",
        })
      },
    })

    await client.healthcareOperations.outpatientVisits.start(VISIT_ID, 7)

    expect(body).toEqual({ version: 7, disposition: undefined })
  })

  it("discharges and cancels an inpatient stay", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({ id: STAY_ID, version: 2, status: "discharged" })
      },
    })

    await client.healthcareOperations.inpatientStays.discharge(
      STAY_ID,
      1,
      "home"
    )
    await client.healthcareOperations.inpatientStays.cancel(STAY_ID, 1)

    expect(seen).toEqual([
      `https://example.test/api/v1/healthcare-operations/inpatient-management/${STAY_ID}/discharge`,
      `https://example.test/api/v1/healthcare-operations/inpatient-management/${STAY_ID}/cancel`,
    ])
  })

  it("approves, declines, admits and cancels an admission request", async () => {
    const seen: string[] = []
    const bodies: unknown[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        seen.push(String(url))
        bodies.push(JSON.parse(String(init?.body)))

        return Response.json({
          id: ADMISSION_ID,
          version: 2,
          status: "approved",
        })
      },
    })

    await client.healthcareOperations.admissionRequests.approve(ADMISSION_ID, 1)
    await client.healthcareOperations.admissionRequests.decline(ADMISSION_ID, 1)
    await client.healthcareOperations.admissionRequests.admit(
      ADMISSION_ID,
      2,
      STAY_ID
    )
    await client.healthcareOperations.admissionRequests.cancel(ADMISSION_ID, 1)

    expect(seen).toEqual([
      `https://example.test/api/v1/healthcare-operations/admission-management/${ADMISSION_ID}/approve`,
      `https://example.test/api/v1/healthcare-operations/admission-management/${ADMISSION_ID}/decline`,
      `https://example.test/api/v1/healthcare-operations/admission-management/${ADMISSION_ID}/admit`,
      `https://example.test/api/v1/healthcare-operations/admission-management/${ADMISSION_ID}/cancel`,
    ])

    // The admission names the stay the patient is admitted into.
    expect(bodies[2]).toEqual({ version: 2, stayId: STAY_ID })
  })

  it("corrects and approves a discharge summary", async () => {
    const seen: string[] = []
    let body: unknown = null
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        seen.push(`${init?.method ?? "GET"} ${String(url)}`)
        body = JSON.parse(String(init?.body))

        return Response.json({ id: SUMMARY_ID, version: 2, status: "approved" })
      },
    })

    await client.healthcareOperations.dischargeSummaries.update(SUMMARY_ID, 1, {
      summary: "The patient is well.",
    })
    await client.healthcareOperations.dischargeSummaries.approve(SUMMARY_ID, 2)

    expect(seen).toEqual([
      `PATCH https://example.test/api/v1/healthcare-operations/discharge-management/${SUMMARY_ID}`,
      `POST https://example.test/api/v1/healthcare-operations/discharge-management/${SUMMARY_ID}/approve`,
    ])
    expect(body).toEqual({ version: 2 })
  })

  it("accepts, completes, declines and cancels a patient transfer", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({
          id: TRANSFER_ID,
          version: 2,
          status: "accepted",
        })
      },
    })

    await client.healthcareOperations.patientTransfers.accept(TRANSFER_ID, 1)
    await client.healthcareOperations.patientTransfers.complete(TRANSFER_ID, 2)
    await client.healthcareOperations.patientTransfers.decline(TRANSFER_ID, 1)
    await client.healthcareOperations.patientTransfers.cancel(TRANSFER_ID, 1)

    expect(seen).toEqual([
      `https://example.test/api/v1/healthcare-operations/transfer-management/${TRANSFER_ID}/accept`,
      `https://example.test/api/v1/healthcare-operations/transfer-management/${TRANSFER_ID}/complete`,
      `https://example.test/api/v1/healthcare-operations/transfer-management/${TRANSFER_ID}/decline`,
      `https://example.test/api/v1/healthcare-operations/transfer-management/${TRANSFER_ID}/cancel`,
    ])
  })

  it("calls, starts, completes, skips and cancels a queue ticket", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({ id: TICKET_ID, version: 2, status: "called" })
      },
    })

    await client.healthcareOperations.queueTickets.call(TICKET_ID, 1)
    await client.healthcareOperations.queueTickets.start(TICKET_ID, 2)
    await client.healthcareOperations.queueTickets.complete(TICKET_ID, 3)
    await client.healthcareOperations.queueTickets.skip(TICKET_ID, 1)
    await client.healthcareOperations.queueTickets.cancel(TICKET_ID, 1)

    expect(seen).toEqual([
      `https://example.test/api/v1/healthcare-operations/queue-management/${TICKET_ID}/call`,
      `https://example.test/api/v1/healthcare-operations/queue-management/${TICKET_ID}/start`,
      `https://example.test/api/v1/healthcare-operations/queue-management/${TICKET_ID}/complete`,
      `https://example.test/api/v1/healthcare-operations/queue-management/${TICKET_ID}/skip`,
      `https://example.test/api/v1/healthcare-operations/queue-management/${TICKET_ID}/cancel`,
    ])
  })

  it("corrects, assigns and releases a bed", async () => {
    const seen: string[] = []
    let body: unknown = null
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        seen.push(`${init?.method ?? "GET"} ${String(url)}`)
        body = JSON.parse(String(init?.body))

        return Response.json({ id: BED_ID, version: 2, status: "available" })
      },
    })

    await client.healthcareOperations.beds.update(BED_ID, 1, {
      status: "cleaning",
    })
    await client.healthcareOperations.beds.assign(BED_ID, 2, STAY_ID)
    await client.healthcareOperations.beds.release(BED_ID, 3)

    expect(seen).toEqual([
      `PATCH https://example.test/api/v1/healthcare-operations/bed-management/${BED_ID}`,
      `POST https://example.test/api/v1/healthcare-operations/bed-management/${BED_ID}/assign`,
      `POST https://example.test/api/v1/healthcare-operations/bed-management/${BED_ID}/release`,
    ])
    expect(body).toEqual({ version: 3 })
  })

  it("corrects a ward", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({ id: WARD_ID, version: 2, status: "active" })
      },
    })

    await client.healthcareOperations.wards.update(WARD_ID, 1, {
      name: "Surgical",
    })

    expect(seen).toEqual([
      `https://example.test/api/v1/healthcare-operations/ward-management/${WARD_ID}`,
    ])
  })

  it("amends a nursing note and says why", async () => {
    const seen: string[] = []
    let body: unknown = null
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        seen.push(String(url))
        body = JSON.parse(String(init?.body))

        return Response.json({ id: NOTE_ID, version: 2 })
      },
    })

    await client.healthcareOperations.nursingNotes.amend(
      NOTE_ID,
      1,
      "Corrected dose.",
      "Typo"
    )

    expect(seen).toEqual([
      `https://example.test/api/v1/healthcare-operations/nursing-management/${NOTE_ID}/amendments`,
    ])
    expect(body).toEqual({
      version: 1,
      body: "Corrected dose.",
      reason: "Typo",
    })
  })

  it("starts and completes an emergency visit", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({
          id: EMERGENCY_ID,
          version: 2,
          status: "in_treatment",
        })
      },
    })

    await client.healthcareOperations.emergencyVisits.start(EMERGENCY_ID, 1)
    await client.healthcareOperations.emergencyVisits.complete(EMERGENCY_ID, 2)

    expect(seen).toEqual([
      `https://example.test/api/v1/healthcare-operations/emergency-management/${EMERGENCY_ID}/start`,
      `https://example.test/api/v1/healthcare-operations/emergency-management/${EMERGENCY_ID}/complete`,
    ])
  })

  it("ends a critical care stay", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({ id: CRITICAL_ID, version: 2, status: "ended" })
      },
    })

    await client.healthcareOperations.criticalCareStays.end(CRITICAL_ID, 1)

    expect(seen).toEqual([
      `https://example.test/api/v1/healthcare-operations/critical-care/${CRITICAL_ID}/end`,
    ])
  })

  it("confirms, starts, completes and cancels an operation booking", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({
          id: BOOKING_ID,
          version: 2,
          status: "confirmed",
        })
      },
    })

    await client.healthcareOperations.operatingRooms.confirm(BOOKING_ID, 1)
    await client.healthcareOperations.operatingRooms.start(BOOKING_ID, 2)
    await client.healthcareOperations.operatingRooms.complete(BOOKING_ID, 3)
    await client.healthcareOperations.operatingRooms.cancel(BOOKING_ID, 1)

    expect(seen).toEqual([
      `https://example.test/api/v1/healthcare-operations/operating-room-management/${BOOKING_ID}/confirm`,
      `https://example.test/api/v1/healthcare-operations/operating-room-management/${BOOKING_ID}/start`,
      `https://example.test/api/v1/healthcare-operations/operating-room-management/${BOOKING_ID}/complete`,
      `https://example.test/api/v1/healthcare-operations/operating-room-management/${BOOKING_ID}/cancel`,
    ])
  })

  it("creates and corrects an operating room", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        seen.push(`${init?.method ?? "GET"} ${String(url)}`)

        return Response.json({ id: ROOM_ID, version: 2, status: "active" })
      },
    })

    await client.healthcareOperations.operatingRooms.createRoom({
      facilityId: ROOM_ID,
      code: "OR-1",
      name: "Theatre One",
    })
    await client.healthcareOperations.operatingRooms.updateRoom(ROOM_ID, 1, {
      name: "Main",
    })

    expect(seen).toEqual([
      `POST https://example.test/api/v1/healthcare-operations/operating-room-management/rooms`,
      `PATCH https://example.test/api/v1/healthcare-operations/operating-room-management/rooms/${ROOM_ID}`,
    ])
  })

  it("matches, issues, completes and cancels a blood request", async () => {
    const seen: string[] = []
    let body: unknown = null
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        seen.push(`${init?.method ?? "GET"} ${String(url)}`)
        body = JSON.parse(String(init?.body))

        return Response.json({
          id: BLOOD_REQUEST_ID,
          version: 2,
          status: "matched",
        })
      },
    })

    await client.healthcareOperations.bloodServices.match(
      BLOOD_REQUEST_ID,
      1,
      BLOOD_UNIT_ID,
      "compatible"
    )
    await client.healthcareOperations.bloodServices.issue(
      BLOOD_REQUEST_ID,
      2,
      CROSSMATCH_ID
    )
    await client.healthcareOperations.bloodServices.complete(
      BLOOD_REQUEST_ID,
      3
    )
    await client.healthcareOperations.bloodServices.cancel(BLOOD_REQUEST_ID, 1)

    expect(seen).toEqual([
      `POST https://example.test/api/v1/healthcare-operations/blood-services/${BLOOD_REQUEST_ID}/match`,
      `POST https://example.test/api/v1/healthcare-operations/blood-services/${BLOOD_REQUEST_ID}/issue`,
      `POST https://example.test/api/v1/healthcare-operations/blood-services/${BLOOD_REQUEST_ID}/complete`,
      `POST https://example.test/api/v1/healthcare-operations/blood-services/${BLOOD_REQUEST_ID}/cancel`,
    ])
    expect(body).toEqual({ version: 1 })
  })

  it("creates, releases and discards a unit of blood", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        seen.push(`${init?.method ?? "GET"} ${String(url)}`)

        return Response.json({
          id: BLOOD_UNIT_ID,
          version: 2,
          status: "available",
        })
      },
    })

    await client.healthcareOperations.bloodServices.createUnit({
      workspaceId: "00000000-0000-4000-8000-000000000011",
      unitCode: "U-1",
      component: "red_cells",
      bloodGroup: "O",
      rh: "positive",
      collectedAt: "2026-01-01T00:00:00Z",
      expiresAt: "2026-02-01T00:00:00Z",
    })
    await client.healthcareOperations.bloodServices.releaseUnit(
      BLOOD_UNIT_ID,
      1
    )
    await client.healthcareOperations.bloodServices.discardUnit(
      BLOOD_UNIT_ID,
      1
    )

    expect(seen).toEqual([
      `POST https://example.test/api/v1/healthcare-operations/blood-services/units`,
      `POST https://example.test/api/v1/healthcare-operations/blood-services/units/${BLOOD_UNIT_ID}/release`,
      `POST https://example.test/api/v1/healthcare-operations/blood-services/units/${BLOOD_UNIT_ID}/discard`,
    ])
  })

  it("transfuses and returns a crossmatch", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({
          id: CROSSMATCH_ID,
          version: 2,
          status: "transfused",
        })
      },
    })

    await client.healthcareOperations.bloodServices.transfuse(CROSSMATCH_ID, 1)
    await client.healthcareOperations.bloodServices.return(CROSSMATCH_ID, 1)

    expect(seen).toEqual([
      `https://example.test/api/v1/healthcare-operations/blood-services/crossmatches/${CROSSMATCH_ID}/transfuse`,
      `https://example.test/api/v1/healthcare-operations/blood-services/crossmatches/${CROSSMATCH_ID}/return`,
    ])
  })
})
