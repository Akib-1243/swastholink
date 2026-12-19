"use client"

import { ProfessionalVerificationBoard } from "./professional-verification-board"
import type { ProfessionalVerificationBoardConfig } from "../types/professional-verification-records"

const CONFIG: ProfessionalVerificationBoardConfig = {
  resource: "verification-requests",
  title: "Rejected professionals",
  singular: "verification request",
  statusField: "status",
  query: {"subjectType": "professional", "status": "rejected"},
}

/** Rejected: a register read from the admin API. */
export function ProfessionalRejectedView() {
  return <ProfessionalVerificationBoard config={CONFIG} />
}
