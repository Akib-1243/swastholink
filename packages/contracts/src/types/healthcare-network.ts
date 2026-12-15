import type { CatalogEntry } from "./healthcare-access"

export type ProfessionCode =
  | "physician"
  | "nurse"
  | "pharmacist"
  | "dentist"
  | "lab_specialist"
  | "allied_health"

export type CredentialType =
  "medical_license" | "nursing_license" | "pharmacy_license" | "specialty_board"

export type HealthcareOrganizationType =
  "hospital" | "clinic" | "diagnostic_center" | "pharmacy" | "telehealth"

export type PublicationStatus = "draft" | "published" | "suspended"

export type Specialty = CatalogEntry

export interface Professional {
  readonly id: string
  readonly publicName: string
  readonly slug: string
  readonly professionCode: ProfessionCode
  readonly publicationStatus: PublicationStatus
  /** A reviewer verified a credential that has not expired. */
  readonly verified: boolean
  /** Chosen by the professional; reviewers do not check them. */
  readonly specialties: readonly Pick<Specialty, "id" | "code" | "name">[]
  readonly isMine: boolean
  readonly version: number
}

/** Returned only to the professional who owns it. */
export interface ProfessionalCredential {
  readonly id: string
  readonly professionalId: string
  readonly issuer: string
  readonly credentialType: CredentialType
  readonly identifier: string
  readonly status:
    "unverified" | "pending" | "verified" | "rejected" | "revoked"
  readonly expiresOn: string | null
  readonly expired: boolean
  readonly createdAt: string | null
}

export interface HealthcareOrganization {
  readonly id: string
  readonly organizationId: string
  readonly name: string
  readonly slug: string
  readonly organizationType: HealthcareOrganizationType
  readonly publicationStatus: PublicationStatus
  readonly version: number
  /** What a patient connects to or shares records with. */
  readonly workspaces: readonly { readonly id: string; readonly name: string }[]
}

export interface HealthcareFacility {
  readonly id: string
  readonly healthcareOrganizationId: string
  readonly name: string
  readonly slug: string
  readonly city: string | null
  readonly district: string | null
  readonly address: string | null
  readonly status: "active" | "inactive"
  readonly version: number
}
