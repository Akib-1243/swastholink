import type { SelectOption } from "@/components/shared"
import type { CredentialType } from "../types/credential"

export const credentialTypeOptions: readonly SelectOption<CredentialType>[] = [
  { value: "medical_license", label: "Medical license" },
  { value: "nursing_license", label: "Nursing license" },
  { value: "pharmacy_license", label: "Pharmacy license" },
  { value: "specialty_board", label: "Specialty board" },
]
