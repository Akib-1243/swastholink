"use client"

import { useQuery } from "@tanstack/react-query"
import { getHealth, getReady } from "../api/system-health"

/** Probes the API's health and readiness endpoints together. */
export function useSystemHealth() {
  return useQuery({
    queryKey: ["admin", "system-health"],
    queryFn: async () => {
      const [health, ready] = await Promise.allSettled([
        getHealth(),
        getReady(),
      ])
      if (health.status === "rejected" && ready.status === "rejected") {
        throw health.reason
      }
      return { health, ready }
    },
  })
}
