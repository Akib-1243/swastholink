export const MONITORING_PLANS_PER_PAGE = 20

/** The kinds of value a patient can keep track of. */
export const monitoringMetricLabels = {
  blood_pressure: "Blood pressure",
  blood_glucose: "Blood glucose",
  weight: "Weight",
  heart_rate: "Heart rate",
  temperature: "Temperature",
  spo2: "Oxygen saturation",
  steps: "Steps",
  sleep: "Sleep",
} as const satisfies Readonly<Record<string, string>>

export function monitoringMetricLabel(metricType: string): string {
  return (
    monitoringMetricLabels[
      metricType as keyof typeof monitoringMetricLabels
    ] ?? "Measurement"
  )
}

/** The unit each metric is normally recorded in, when the plan does not name one. */
export const monitoringMetricUnits = {
  blood_pressure: "mmHg",
  blood_glucose: "mmol/L",
  weight: "kg",
  heart_rate: "bpm",
  temperature: "°C",
  spo2: "%",
  steps: "steps",
  sleep: "hours",
} as const satisfies Readonly<Record<string, string>>

export function monitoringMetricUnit(metricType: string): string {
  return (
    monitoringMetricUnits[metricType as keyof typeof monitoringMetricUnits] ??
    ""
  )
}

/** How the reading sits against the target the patient set. */
export function measurementAgainstTarget(
  value: number,
  target: number | null,
  direction: string
): "within" | "below" | "above" | "unknown" {
  if (target === null) {
    return "unknown"
  }
  if (direction === "below") {
    return value <= target ? "within" : "above"
  }
  if (direction === "above") {
    return value >= target ? "within" : "below"
  }
  return value === target ? "within" : "below"
}

/** The plain-language reading of where the value sits against the target. */
export function measurementTargetLabel(
  value: number,
  target: number | null,
  direction: string
): string {
  const position = measurementAgainstTarget(value, target, direction)
  switch (position) {
    case "within":
      return "On target"
    case "above":
      return "Above the target"
    case "below":
      return "Below the target"
    default:
      return "No target set"
  }
}

/** When the reading was taken, in the patient's own timezone. */
export function measurementTime(value: string | null): string {
  if (!value) {
    return "Not available"
  }
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeStyle: "short",
    timeZone: "Asia/Dhaka",
  }).format(date)
}

/** The date the reading was taken, without the time of day. */
export function measurementDate(value: string | null): string {
  if (!value) {
    return "Not available"
  }
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeZone: "Asia/Dhaka",
  }).format(date)
}

export function monitoringTargetRange(
  low: number | null,
  high: number | null,
  unit: string
): string {
  if (low === null && high === null) return "No target set."
  if (low === null) return "Target at or below " + high + " " + unit + "."
  if (high === null) return "Target at or above " + low + " " + unit + "."
  return "Target " + low + " to " + high + " " + unit + "."
}
