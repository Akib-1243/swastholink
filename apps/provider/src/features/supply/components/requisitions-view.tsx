"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/requisitions",
  title: "Requisitions",
  singular: "requisition",
  statusField: "status",
  statusOptions: ["draft", "submitted", "approved", "declined", "cancelled"],
  fields: [
    { name: "warehouseId", label: "Warehouse ID", required: true },
    { name: "justification", label: "Justification", kind: "textarea" },
  ],
  actions: [
    { label: "Submit", verb: "submit", when: ["draft"] },
    { label: "Approve", verb: "approve", when: ["submitted"] },
    {
      label: "Decline",
      verb: "decline",
      confirm: "Decline this requisition?",
      tone: "destructive",
      when: ["submitted"],
    },
  ],
}

export function SupplyRequisitionsView() {
  return <SupplyBoard config={CONFIG} />
}
