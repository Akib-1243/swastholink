"use client"

import { useQuery } from "@tanstack/react-query"
import { getSlots } from "../api/get-slots"
import { parseSlotQuery } from "../schemas/slot-query"

/** Live open times of one professional for the chosen day. */
export function useSlots(input: {
  professionalId: string
  date?: string
  visitMode?: string
}) {
  const query = parseSlotQuery(input)
  return useQuery({
    queryKey: ["discovery", "slots", query],
    queryFn: () => getSlots(query),
    enabled: query.professionalId.length > 0,
  })
}
