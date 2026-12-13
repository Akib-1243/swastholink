"use client"

import { createContext, useMemo, type ReactNode } from "react"
import type { AuthSession, IdentitySummary } from "@swastholink/contracts"
import { isValidSession } from "../session/session"

export interface AuthContextValue {
  readonly session: AuthSession | null
  readonly identity: IdentitySummary | null
  readonly isAuthenticated: boolean
}

export const AuthContext = createContext<AuthContextValue>({
  session: null,
  identity: null,
  isAuthenticated: false,
})

export interface AuthProviderProps {
  readonly initialSession?: AuthSession | null
  readonly children: ReactNode
}

export function AuthProvider({
  initialSession = null,
  children,
}: AuthProviderProps) {
  const value = useMemo<AuthContextValue>(() => {
    const valid = isValidSession(initialSession) ? initialSession : null
    return {
      session: valid,
      identity: valid?.identity ?? null,
      isAuthenticated: valid !== null,
    }
  }, [initialSession])

  return <AuthContext value={value}>{children}</AuthContext>
}
