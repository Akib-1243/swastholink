"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/care-episodes",
  actions: [
    { label: "Activate", verb: "activate", confirm: "Activate this care episode?" },
    { label: "Hold", verb: "hold", confirm: "Put this episode on hold?" },
    { label: "Complete", verb: "complete", confirm: "Complete this care episode?" },
  ],
  title: "Care episodes",
  singular: "episode",
  statusField: "status",
  statusOptions: ["open", "active", "closed"],
  detailBase: "/care/episodes",
  fields: [{ name: "patientId", label: "Patient ID", required: true }, { name: "title", label: "Title" }],
}

export function CareEpisodesView() {
  return <CareBoard config={CONFIG} />
}
