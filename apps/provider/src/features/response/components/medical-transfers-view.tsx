"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/medical-transfers",
  title: "Medical transfers",
  singular: "medical transfer",
  statusField: "status",
  statusOptions: [
    "requested",
    "accepted",
    "in_transit",
    "completed",
    "cancelled",
  ],
}

export function ResponseMedicalTransfersView() {
  return <ResponseBoard config={CONFIG} />
}
