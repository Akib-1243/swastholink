import type {
  EnrollOrganizationPayload,
  EnrollPatientPayload,
  EnrollProfessionalPayload,
} from "@swastholink/api-client"

export type AdministrativeGender = NonNullable<
  EnrollPatientPayload["administrativeGender"]
>
export type ProfessionCode = EnrollProfessionalPayload["professionCode"]
export type OrganizationType = EnrollOrganizationPayload["organizationType"]
