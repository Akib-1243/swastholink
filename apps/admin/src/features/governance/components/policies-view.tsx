"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "governance/policies",
  title: "Policies",
  singular: "policy",
  titleField: "title",
  statusField: "status",
  statusOptions: ["draft", "approved", "retired"],
  actions: [
    { label: "Approve", verb: "approve", when: ["draft"] },
    {
      label: "Retire",
      verb: "retire",
      confirm: "Retire this policy?",
      when: ["approved"],
    },
  ],
}

/** Policies: a register read from the admin API. */
export function GovernancePoliciesView() {
  return <GovernanceBoard config={CONFIG} />
}
