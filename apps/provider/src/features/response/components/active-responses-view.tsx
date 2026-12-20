"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/active-responses",
  title: "Active responses",
  singular: "active response",
  statusField: "status",
  statusOptions: [
    "dispatched",
    "en_route",
    "on_scene",
    "transporting",
    "completed",
    "cancelled",
  ],
}

export function ResponseActiveResponsesView() {
  return <ResponseBoard config={CONFIG} />
}
