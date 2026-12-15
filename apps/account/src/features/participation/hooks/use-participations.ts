"use client"

import { useResource } from "@/hooks/use-resource"
import { getParticipations } from "../api/get-participations"

export function useParticipations() {
  return useResource(getParticipations, "Could not load participations.")
}
