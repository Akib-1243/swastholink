"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "exchanges",
  title: "Failed jobs",
  singular: "failed exchange",
  query: {"status": "failed"},
}

/** Failed Jobs: a register read from the admin API. */
export function IntegrationsFailedJobsView() {
  return <InteroperabilityBoard config={CONFIG} />
}
