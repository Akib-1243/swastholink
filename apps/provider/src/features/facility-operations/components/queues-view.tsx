"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/queue-management",
  title: "Queues",
  singular: "queue ticket",
  statusField: "status",
  statusOptions: [
    "waiting",
    "called",
    "in_service",
    "done",
    "skipped",
    "cancelled",
  ],
  fields: [
    { name: "departmentId", label: "Department ID", required: true },
    { name: "patientId", label: "Patient ID", required: true },
    {
      name: "priority",
      label: "Priority",
      kind: "select",
      options: [
        { value: "normal", label: "Normal" },
        { value: "elderly", label: "Elderly" },
        { value: "emergency", label: "Emergency" },
      ],
    },
  ],
  actions: [
    { label: "Call", verb: "call", when: ["waiting"] },
    { label: "Start", verb: "start", when: ["called"] },
    { label: "Complete", verb: "complete", when: ["in_service"] },
    {
      label: "Skip",
      verb: "skip",
      when: ["waiting", "called"],
      confirm: "Skip this ticket? The patient is not seen this time.",
    },
    {
      label: "Cancel",
      verb: "cancel",
      when: ["waiting", "called", "in_service"],
      tone: "destructive",
      confirm: "Cancel this ticket?",
    },
  ],
}

export function QueuesView() {
  return <FacilityBoard config={CONFIG} />
}
