"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/response-incidents",
  title: "Incidents",
  singular: "incident",
  statusField: "status",
  statusOptions: ["open", "investigating", "resolved", "closed"],
}

export function ResponseIncidentsView() {
  return <ResponseBoard config={CONFIG} />
}
