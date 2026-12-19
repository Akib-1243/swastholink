"use client"

import { PatientRecordsBoard } from "./patient-records-board"
import type { PatientRecordsBoardConfig } from "../types/records"

const CONFIG: PatientRecordsBoardConfig = {
  resource: "documents",
  title: "Documents",
  singular: "document",
  statusField: "status",
  statusOptions: ["active", "archived"],
  detailBase: "/documents",
  patientScoped: true,
  searchable: false,
}

/** Clinical documents held for the patient in the URL. */
export function PatientDocumentsView() {
  return <PatientRecordsBoard config={CONFIG} />
}
