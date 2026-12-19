"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "interoperability/patient-matching",
  title: "Patient matching",
  singular: "match candidate",
  statusField: "status",
  statusOptions: ["pending", "matched", "rejected"],
}

/** Patient Matching: a register read from the admin API. */
export function IntegrationsPatientMatchingView() {
  return <InteroperabilityBoard config={CONFIG} />
}
