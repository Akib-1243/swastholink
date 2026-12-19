"use client"

import { OrganizationsBoard } from "./organizations-board"
import type { OrganizationsBoardConfig } from "../types/organizations-records"

const CONFIG: OrganizationsBoardConfig = {
  resource: "memberships",
  title: "Memberships",
  singular: "membership",
  statusField: "status",
  statusOptions: ["invited", "active", "suspended", "revoked"],
}

/** Members: a register read from the admin API. */
export function OrganizationsMembersView() {
  return <OrganizationsBoard config={CONFIG} />
}
