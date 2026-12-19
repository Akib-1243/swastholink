"use client"

import { PrivacyBoard } from "./privacy-board"
import type { PrivacyBoardConfig } from "../types/privacy-records"

const CONFIG: PrivacyBoardConfig = {
  resource: "privacy/data-subject-requests",
  title: "Privacy requests",
  singular: "privacy request",
  statusField: "status",
  statusOptions: ["pending", "in_progress", "completed", "refused"],
}

/** Privacy: a register read from the admin API. */
export function PrivacyView() {
  return <PrivacyBoard config={CONFIG} />
}
