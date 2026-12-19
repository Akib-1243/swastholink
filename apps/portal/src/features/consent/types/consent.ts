import type {
  ClinicalRecordKind,
  ConsentAction,
  ConsentPurpose,
} from "@swastholink/contracts"

export type ConsentScopeInput = { action: ConsentAction } & (
  | { recordKind: ClinicalRecordKind; recordId?: never }
  | { recordId: string; recordKind?: never }
)

export type ConsentGrantInput = {
  readonly patientId: string
  readonly purpose: ConsentPurpose
  readonly validUntil: string
  readonly scopes: readonly ConsentScopeInput[]
} & (
  | {
      readonly recipientProfessionalId: string
      readonly recipientWorkspaceId?: never
    }
  | {
      readonly recipientWorkspaceId: string
      readonly recipientProfessionalId?: never
    }
)
