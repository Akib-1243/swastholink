"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/prehospital-care",
  title: "Prehospital",
  singular: "prehospital record",
  statusField: "status",
  statusOptions: ["open", "in_progress", "completed", "cancelled"],
}

export function ResponsePrehospitalView() {
  return <ResponseBoard config={CONFIG} />
}
