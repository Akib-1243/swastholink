"use client"

import { IntegrationBoard } from "./interoperability-board"
import type { IntegrationBoardConfig } from "../types/records"

const CONFIG: IntegrationBoardConfig = {
  resource: "interoperability/reconciliation",
  title: "Reconciliation",
  singular: "reconciliation item",
  statusField: "status",
  statusOptions: ["open", "pending", "resolved", "dismissed"],
}

export function IntegrationReconciliationView() {
  return <IntegrationBoard config={CONFIG} />
}
