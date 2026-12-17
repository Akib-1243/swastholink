import type { CareRecord } from "./care-delivery"

/** One reading taken at home. It is not a clinical observation. */
export interface HealthMeasurement {
  readonly id: string
  readonly planId: string
  readonly metricCode: string
  readonly value: number
  /** The lower number of a blood pressure, otherwise null. */
  readonly valueSecond: number | null
  readonly unitCode: string
  readonly measuredAt: string
  readonly source: "manual" | "device"
  readonly deviceLabel: string | null
  /** False when a clinician wrote down what the patient told. */
  readonly recordedByPatient: boolean
}

/** Nobody is alerted when a reading is outside the target. The page must say so. */
export interface HealthMonitoringPlan extends CareRecord<
  "active" | "paused" | "ended"
> {
  readonly patientId: string
  readonly workspaceId: string
  /** `blood_pressure` is the only metric with two numbers. */
  readonly metricCode: string
  readonly frequencyText: string
  readonly unitCode: string
  readonly targetLow: number | null
  readonly targetHigh: number | null
  /** `YYYY-MM-DD`. */
  readonly startsOn: string
  readonly endsOn: string | null
  readonly orderedByProfessionalId: string | null
}

export interface HealthMonitoringPlanDetail extends HealthMonitoringPlan {
  /** The newest 30. */
  readonly measurements: readonly HealthMeasurement[]
}

export type CreateHealthMonitoringPlanRequest = Pick<
  HealthMonitoringPlan,
  | "patientId"
  | "workspaceId"
  | "metricCode"
  | "frequencyText"
  | "unitCode"
  | "startsOn"
> &
  Partial<Pick<HealthMonitoringPlan, "endsOn" | "targetLow" | "targetHigh">>

export type CreateHealthMeasurementRequest = Pick<
  HealthMeasurement,
  "value" | "measuredAt"
> &
  Partial<Pick<HealthMeasurement, "valueSecond" | "source" | "deviceLabel">>

/** Something to be done by a date, for example a vaccine or a screening. */
export interface PreventiveHealthPlan extends CareRecord<
  "due" | "completed" | "declined" | "cancelled"
> {
  readonly patientId: string
  readonly workspaceId: string
  readonly interventionCode: string
  readonly title: string
  /** `YYYY-MM-DD`. */
  readonly dueOn: string | null
  /** The medical record that shows it was done. */
  readonly completedRecordId: string | null
}

export type CreatePreventiveHealthPlanRequest = Pick<
  PreventiveHealthPlan,
  "patientId" | "workspaceId" | "interventionCode" | "title"
> &
  Partial<Pick<PreventiveHealthPlan, "dueOn">>

/** The care of one pregnancy. Dates are `YYYY-MM-DD`; the server calculates none of them. */
export interface MaternalHealthEpisode extends CareRecord<
  "active" | "completed" | "ended"
> {
  readonly patientId: string
  readonly workspaceId: string
  readonly leadProfessionalId: string | null
  readonly startedOn: string
  readonly lastMenstrualOn: string | null
  readonly estimatedDueOn: string | null
  readonly endedOn: string | null
  readonly outcomeCode: string | null
}

export type CreateMaternalHealthEpisodeRequest = Pick<
  MaternalHealthEpisode,
  "patientId" | "workspaceId" | "startedOn"
> &
  Partial<
    Pick<
      MaternalHealthEpisode,
      "leadProfessionalId" | "lastMenstrualOn" | "estimatedDueOn"
    >
  >

export interface FinishMaternalHealthEpisodeRequest {
  readonly version: number
  readonly outcomeCode: string
  /** Today when left out. */
  readonly endedOn?: string
}
