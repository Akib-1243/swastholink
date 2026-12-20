"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/care-tasks",
  actions: [
    {
      label: "Complete",
      verb: "complete",
      when: ["pending"],
      confirm: "Mark this care task done?",
    },
    {
      label: "Cancel",
      verb: "cancel",
      when: ["pending"],
      tone: "destructive",
      confirm: "Cancel this care task? It stays in the record as cancelled.",
    },
  ],
  title: "Care tasks",
  singular: "care task",
  statusField: "status",
  statusOptions: ["pending", "in_progress", "completed", "cancelled", "overdue"],
  fields: [{ name: "title", label: "Title", required: true }, { name: "patientId", label: "Patient ID" }, { name: "dueAt", label: "Due at", kind: "datetime-local" }, { name: "description", label: "Description", kind: "textarea" }],
}

export function CareTasksView() {
  return <CareBoard config={CONFIG} />
}
