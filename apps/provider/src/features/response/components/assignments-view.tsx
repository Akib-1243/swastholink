"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/response-assignments",
  title: "Assignments",
  singular: "assignment",
  statusField: "status",
  statusOptions: ["assigned", "accepted", "declined", "completed", "cancelled"],
}

export function ResponseAssignmentsView() {
  return <ResponseBoard config={CONFIG} />
}
