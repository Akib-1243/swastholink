"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/response-requests",
  title: "Response requests",
  singular: "response request",
  statusField: "status",
  statusOptions: [
    "pending",
    "assigned",
    "accepted",
    "dispatched",
    "completed",
    "cancelled",
  ],
  detailBase: "/response/requests",
}

export function ResponseRequestsView() {
  return <ResponseBoard config={CONFIG} />
}
