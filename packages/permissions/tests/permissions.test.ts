import { describe, expect, it } from "vitest"
import type { AuthSession } from "@swastholink/contracts"
import { can, clinicalCapabilities, hasCapability } from "../src"

describe("@swastholink/permissions", () => {
  it("denies by default when session is missing or lacks capability", () => {
    expect(can(null, "ws_1", "clinical:records.read")).toBe(false)
    expect(hasCapability(clinicalCapabilities, "clinical:records.read")).toBe(
      true
    )
  })

  it("grants UI capability only for active workspace membership and valid session", () => {
    const now = Date.parse("2026-12-13T12:00:00Z")
    const session: AuthSession = {
      sessionId: "sess_1",
      identity: {
        userId: "usr_1",
        accountId: "acc_1",
        displayName: "Dr. Synthetic",
        email: "clinician@example.test",
        emailVerifiedAt: "2026-01-01T00:00:00Z",
        status: "active",
        participations: [{ type: "professional", verified: true }],
      },
      activeWorkspaceId: "ws_1",
      memberships: [
        {
          workspace: {
            workspaceId: "ws_1",
            organizationId: "org_1",
            slug: "general-clinic",
            name: "General Clinic",
            kind: "practice",
          },
          role: "clinician",
          status: "active",
          capabilities: ["clinical:records.read"],
        },
      ],
      capabilities: [],
      assurance: "standard",
      issuedAt: "2026-12-13T10:00:00Z",
      expiresAt: "2026-12-13T14:00:00Z",
    }

    expect(can(session, "ws_1", "clinical:records.read", now)).toBe(true)
    expect(can(session, "ws_2", "clinical:records.read", now)).toBe(false)
    expect(can(session, "ws_1", "clinical:records.write", now)).toBe(false)
    expect(
      can(
        { ...session, capabilities: ["clinical:records.write"] },
        "ws_1",
        "clinical:records.write",
        now
      )
    ).toBe(false)
  })
})
