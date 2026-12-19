"use client"

import { OrganizationsBoard } from "./organizations-board"
import type { OrganizationsBoardConfig } from "../types/organizations-records"

const CONFIG: OrganizationsBoardConfig = {
  resource: "verification-requests",
  title: "Rejected organizations",
  singular: "verification request",
  statusField: "status",
  query: {"subjectType": "organization", "status": "rejected"},
}

/** Rejected: a register read from the admin API. */
export function OrganizationsRejectedView() {
  return <OrganizationsBoard config={CONFIG} />
}
