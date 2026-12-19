"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "patients",
  title: "Care patients",
  singular: "patient",
  readOnly: true,
}

export function CarePatientsView() {
  return <CareBoard config={CONFIG} />
}
