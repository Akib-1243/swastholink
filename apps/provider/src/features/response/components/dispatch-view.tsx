"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/dispatch",
  title: "Dispatch",
  singular: "dispatch",
  statusField: "status",
  statusOptions: ["pending", "dispatched", "completed", "cancelled"],
}

export function ResponseDispatchView() {
  return <ResponseBoard config={CONFIG} />
}
