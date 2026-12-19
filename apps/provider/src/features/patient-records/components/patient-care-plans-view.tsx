"use client"

import { PatientRecordsBoard } from "./patient-records-board"
import type { PatientRecordsBoardConfig } from "../types/records"

const CONFIG: PatientRecordsBoardConfig = {
  resource: "clinical/care-plans",
  title: "Care plans",
  singular: "care plan",
  statusField: "status",
  statusOptions: ["draft", "active", "completed", "cancelled"],
  detailBase: "/care/plans",
  patientScoped: true,
}

/** Care plans held for the patient in the URL. */
export function PatientCarePlansView() {
  return <PatientRecordsBoard config={CONFIG} />
}
