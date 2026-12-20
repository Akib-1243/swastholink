"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/medical-transportation",
  title: "Transportation",
  singular: "transport job",
  statusField: "status",
  statusOptions: [
    "requested",
    "scheduled",
    "in_progress",
    "completed",
    "cancelled",
  ],
}

export function ResponseTransportationView() {
  return <ResponseBoard config={CONFIG} />
}
