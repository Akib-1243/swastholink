"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "exchanges",
  title: "Transactions",
  singular: "exchange",
  statusField: "status",
}

/** Transactions: a register read from the admin API. */
export function IntegrationsTransactionsView() {
  return <InteroperabilityBoard config={CONFIG} />
}
