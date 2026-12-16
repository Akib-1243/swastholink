import type { ObservationValue } from "../schemas/lab-report-detail"

export function formatObservationValue(
  observation: Pick<ObservationValue, "value" | "unit">
): string {
  const text =
    typeof observation.value === "boolean"
      ? observation.value
        ? "Yes"
        : "No"
      : observation.value
  return observation.unit ? `${text} ${observation.unit}` : text
}
