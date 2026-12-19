"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/responders",
  title: "Responders",
  singular: "responder",
  statusField: "status",
  statusOptions: ["available", "busy", "offline", "on_duty"],
}

export function ResponseRespondersView() {
  return <ResponseBoard config={CONFIG} />
}
