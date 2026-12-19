"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "system-connections",
  title: "DICOM endpoints",
  singular: "DICOM connection",
  statusField: "status",
  statusOptions: ["active", "revoked", "pending"],
  query: {"protocol": "dicom"},
}

/** DICOM: a register read from the admin API. */
export function IntegrationsDicomView() {
  return <InteroperabilityBoard config={CONFIG} />
}
