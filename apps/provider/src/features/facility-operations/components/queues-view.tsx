"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/queue-management",
  title: "Queues",
  singular: "queue ticket",
  statusField: "status",
  statusOptions: ["waiting", "called", "served", "skipped", "cancelled"],
  fields: [{ name: "queueName", label: "Queue", required: true }, { name: "patientId", label: "Patient ID" }, { name: "priority", label: "Priority", kind: "select", options: [{ value: "normal", label: "Normal" }, { value: "urgent", label: "Urgent" }, { value: "emergency", label: "Emergency" }] }],
}

export function QueuesView() {
  return <FacilityBoard config={CONFIG} />
}
