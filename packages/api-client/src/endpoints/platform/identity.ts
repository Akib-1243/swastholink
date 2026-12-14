import type {
  AccountCapability,
  AccountIdentity,
  AccountParticipation,
} from "@swastholink/contracts"
import type { CsrfHelper } from "../../transport/csrf"
import type { Transport } from "../../transport/fetch"

export interface EnrollPatientPayload {
  readonly displayName: string
  readonly birthDate?: string | null
  readonly administrativeGender?: "female" | "male" | "other" | "unknown" | null
}

export interface EnrollProfessionalPayload {
  readonly publicName: string
  readonly professionCode:
    | "physician"
    | "nurse"
    | "pharmacist"
    | "dentist"
    | "lab_specialist"
    | "allied_health"
  readonly credential: {
    readonly issuer: string
    readonly credentialType:
      | "medical_license"
      | "nursing_license"
      | "pharmacy_license"
      | "specialty_board"
    readonly identifier: string
  }
}

export interface EnrollOrganizationPayload {
  readonly name: string
  readonly slug: string
  readonly organizationType:
    "hospital" | "clinic" | "diagnostic_center" | "pharmacy" | "telehealth"
  readonly facility?: {
    readonly name: string
    readonly city?: string | null
  }
}

export function createPlatformIdentityEndpoints(
  transport: Transport,
  csrf: CsrfHelper
) {
  return {
    me(): Promise<AccountIdentity> {
      return transport.get<AccountIdentity>("/api/v1/identity/me")
    },

    participations(): Promise<readonly AccountParticipation[]> {
      return transport.get<readonly AccountParticipation[]>(
        "/api/v1/identity/participations"
      )
    },

    enrollPatient(
      payload: EnrollPatientPayload,
      idempotencyKey: string = crypto.randomUUID()
    ): Promise<AccountParticipation> {
      return csrf.withCsrf((token) =>
        transport.post<AccountParticipation>("/api/v1/onboarding/patient", {
          idempotencyKey,
          headers: { "X-CSRF-TOKEN": token },
          body: payload,
        })
      )
    },

    enrollProfessional(
      payload: EnrollProfessionalPayload,
      idempotencyKey: string = crypto.randomUUID()
    ): Promise<AccountParticipation> {
      return csrf.withCsrf((token) =>
        transport.post<AccountParticipation>(
          "/api/v1/onboarding/professional",
          {
            idempotencyKey,
            headers: { "X-CSRF-TOKEN": token },
            body: payload,
          }
        )
      )
    },

    enrollOrganization(
      payload: EnrollOrganizationPayload,
      idempotencyKey: string = crypto.randomUUID()
    ): Promise<AccountParticipation> {
      return csrf.withCsrf((token) =>
        transport.post<AccountParticipation>(
          "/api/v1/onboarding/organization",
          {
            idempotencyKey,
            headers: { "X-CSRF-TOKEN": token },
            body: payload,
          }
        )
      )
    },

    capabilities(): Promise<readonly AccountCapability[]> {
      return transport.get<readonly AccountCapability[]>(
        "/api/v1/authorization/capabilities"
      )
    },

    workspaceCapabilities(
      workspaceId: string
    ): Promise<readonly AccountCapability[]> {
      return transport.get<readonly AccountCapability[]>(
        `/api/v1/authorization/workspaces/${encodeURIComponent(workspaceId)}/capabilities`
      )
    },
  }
}
