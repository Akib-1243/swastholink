"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/care-transitions",
  actions: [
    { label: "Accept", verb: "accept", confirm: "Accept this transition of care?" },
    {
      label: "Decline",
      verb: "decline",
      tone: "destructive",
      confirm: "Decline this transition? The referring team sees the decision.",
    },
    { label: "Complete", verb: "complete", confirm: "Mark this transition complete?" },
  ],
  title: "Transitions",
  singular: "transition",
  statusField: "status",
  statusOptions: ["planned", "in_progress", "completed", "cancelled"],
}

export function CareTransitionsView() {
  return <CareBoard config={CONFIG} />
}
