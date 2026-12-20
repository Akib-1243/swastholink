"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/batches",
  title: "Batches",
  singular: "batch",
  titleField: "batchNumber",
  statusField: "status",
  statusOptions: ["active", "quarantined", "released", "expired"],
  fields: [
    { name: "productId", label: "Product ID", required: true },
    { name: "batchNumber", label: "Batch number", required: true },
    { name: "expiresOn", label: "Expires on", kind: "date" },
    { name: "quantity", label: "Quantity" },
  ],
  actions: [
    {
      label: "Quarantine",
      verb: "quarantine",
      confirm: "Quarantine this batch?",
      when: ["active"],
    },
    { label: "Release", verb: "release", when: ["quarantined"] },
  ],
}

export function SupplyBatchesView() {
  return <SupplyBoard config={CONFIG} />
}
