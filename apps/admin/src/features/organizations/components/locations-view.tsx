"use client"

import { OrganizationsBoard } from "./organizations-board"
import type { OrganizationsBoardConfig } from "../types/organizations-records"

const CONFIG: OrganizationsBoardConfig = {
  resource: "platform/locations",
  title: "Locations",
  singular: "location",
  statusField: "status",
  statusOptions: ["active", "inactive"],
}

/** Locations: a register read from the admin API. */
export function OrganizationsLocationsView() {
  return <OrganizationsBoard config={CONFIG} />
}
