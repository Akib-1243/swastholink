"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/coverage",
  title: "Coverage",
  singular: "coverage area",
  statusField: "status",
  statusOptions: ["active", "inactive", "archived"],
}

export function ResponseCoverageView() {
  return <ResponseBoard config={CONFIG} />
}
