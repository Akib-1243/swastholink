"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/medical-handovers",
  title: "Handovers",
  singular: "handover",
  statusField: "status",
  statusOptions: ["pending", "accepted", "completed", "cancelled"],
}

export function ResponseHandoversView() {
  return <ResponseBoard config={CONFIG} />
}
