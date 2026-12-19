"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/readiness",
  title: "Readiness",
  singular: "readiness check",
  statusField: "status",
  statusOptions: ["ready", "partial", "not_ready"],
}

export function ResponseReadinessView() {
  return <ResponseBoard config={CONFIG} />
}
