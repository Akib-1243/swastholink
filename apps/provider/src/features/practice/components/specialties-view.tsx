"use client"

import { PracticeBoard } from "./practice-board"
import type { PracticeBoardConfig } from "../types/records"

const CONFIG: PracticeBoardConfig = {
  resource: "specialties",
  title: "Specialties",
  singular: "specialty",
  readOnly: true,
}

export function PracticeSpecialtiesView() {
  return <PracticeBoard config={CONFIG} />
}
