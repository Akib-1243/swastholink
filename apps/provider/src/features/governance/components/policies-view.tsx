"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/records"

const CONFIG: GovernanceBoardConfig = {
  resource: "governance/policies",
  title: "Policies",
  singular: "policy",
  titleField: "title",
  statusField: "status",
  statusOptions: ["draft", "approved", "retired"],
  fields: [
    { name: "title", label: "Title", required: true },
    { name: "policyKey", label: "Policy key", required: true },
    { name: "release", label: "Release", required: true },
    { name: "effectiveFrom", label: "Effective from", kind: "date" },
    { name: "reviewOn", label: "Review on", kind: "date" },
  ],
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

export function GovernancePoliciesView() {
  return <GovernanceBoard config={CONFIG} />
}
