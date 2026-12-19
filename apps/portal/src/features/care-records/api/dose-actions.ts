import { apiClient } from "@/lib/api/client"

export type DoseStep = "take" | "skip"

/** Records that the patient took or skipped one dose. */
export function changeDose(id: string, version: number, step: DoseStep) {
  const doses = apiClient.careDelivery.medicationSupport
  return step === "take" ? doses.take(id, version) : doses.skip(id, version)
}
