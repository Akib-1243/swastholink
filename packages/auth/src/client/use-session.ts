"use client"

import type { AuthSession } from "@swastholink/contracts"
import { useAuth } from "./use-auth"

export function useSession(): AuthSession | null {
  return useAuth().session
}
