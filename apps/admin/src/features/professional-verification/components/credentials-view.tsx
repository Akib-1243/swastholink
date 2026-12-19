"use client"

import { ProfessionalVerificationBoard } from "./professional-verification-board"
import type { ProfessionalVerificationBoardConfig } from "../types/professional-verification-records"

const CONFIG: ProfessionalVerificationBoardConfig = {
  resource: "professional-credentials",
  title: "Credentials",
  singular: "credential",
  statusField: "status",
  statusOptions: ["pending", "verified", "rejected", "expired"],
}

/** Credentials: a register read from the admin API. */
export function ProfessionalCredentialsView() {
  return <ProfessionalVerificationBoard config={CONFIG} />
}
