"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/care-programs",
  actions: [
    { label: "Activate", verb: "activate", confirm: "Activate this care programme?" },
    {
      label: "Close",
      verb: "close",
      tone: "destructive",
      confirm: "Close this programme? Existing enrolments stay in the record.",
    },
  ],
  title: "Programs",
  singular: "care program",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive", "archived"],
  fields: [{ name: "name", label: "Program name", required: true }, { name: "description", label: "Description", kind: "textarea" }],
}

export function CareProgramsView() {
  return <CareBoard config={CONFIG} />
}
