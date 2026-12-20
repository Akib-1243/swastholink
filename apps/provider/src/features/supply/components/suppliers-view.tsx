"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/suppliers",
  title: "Suppliers",
  singular: "supplier",
  statusField: "status",
  statusOptions: ["pending", "approved", "suspended"],
  fields: [
    { name: "name", label: "Supplier name", required: true },
    { name: "contactEmail", label: "Contact email" },
    { name: "contactPhone", label: "Contact phone" },
    { name: "address", label: "Address", kind: "textarea" },
  ],
  actions: [
    { label: "Approve", verb: "approve", when: ["pending"] },
    {
      label: "Suspend",
      verb: "suspend",
      confirm: "Suspend this supplier?",
      tone: "destructive",
      when: ["approved"],
    },
  ],
}

export function SupplySuppliersView() {
  return <SupplyBoard config={CONFIG} />
}
