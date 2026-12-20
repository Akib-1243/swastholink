import { ApiError } from "@swastholink/api-client"
import type { MfaSetup } from "@swastholink/contracts"
import { useQuery } from "@tanstack/react-query"
import { useState } from "react"
import {
  beginMfaSetup,
  confirmMfa,
  confirmPassword as confirmPasswordRequest,
  disableMfa,
  getMfaStatus,
  regenerateMfaRecoveryCodes,
} from "../api/mfa"

export interface MfaNotice {
  readonly tone: "success" | "error"
  readonly title: string
}

function describeError(error: unknown, fallback: string): string {
  if (error instanceof ApiError) {
    const field = Object.values(error.fieldErrors ?? {}).flat()[0]
    return field ?? error.message
  }
  return fallback
}

/** Two-step verification status and the actions that change it. */
export function useMfaSettings() {
  const { data, isPending, isError, refetch } = useQuery({
    queryKey: ["auth", "mfa"],
    queryFn: getMfaStatus,
  })
  const [notice, setNotice] = useState<MfaNotice | null>(null)
  const [needsPassword, setNeedsPassword] = useState(false)
  const [pending, setPending] = useState(false)
  const [setup, setSetup] = useState<MfaSetup | null>(null)
  const [recoveryCodes, setRecoveryCodes] = useState<readonly string[] | null>(
    null
  )

  async function attempt<T>(action: () => Promise<T>): Promise<T | null> {
    setPending(true)
    setNotice(null)
    try {
      return await action()
    } catch (error) {
      if (error instanceof ApiError && error.status === 403) {
        setNeedsPassword(true)
        setNotice({
          tone: "error",
          title: "Confirm your password before changing two-step verification.",
        })
      } else {
        setNotice({
          tone: "error",
          title: describeError(
            error,
            "The request could not be completed right now."
          ),
        })
      }
      return null
    } finally {
      setPending(false)
    }
  }

  return {
    status: data ?? null,
    loading: isPending,
    failed: isError,
    reload: () => void refetch(),
    notice,
    pending,
    needsPassword,
    setup,
    recoveryCodes,
    clearRecoveryCodes: () => setRecoveryCodes(null),
    startSetup: async () => {
      const result = await attempt(beginMfaSetup)
      if (result) setSetup(result)
      return result !== null
    },
    confirmEnrolment: async (code: string) => {
      const result = await attempt(() => confirmMfa(code.trim()))
      if (!result) return false
      setSetup(null)
      setRecoveryCodes(result.recoveryCodes)
      setNotice({
        tone: "success",
        title: "Two-step verification is on. Save your backup codes now.",
      })
      await refetch()
      return true
    },
    disable: async (code: string) => {
      const result = await attempt(() => disableMfa(code.trim()))
      if (!result) return false
      setSetup(null)
      setRecoveryCodes(null)
      setNotice({ tone: "success", title: "Two-step verification is off." })
      await refetch()
      return true
    },
    regenerate: async (code: string) => {
      const result = await attempt(() =>
        regenerateMfaRecoveryCodes(code.trim())
      )
      if (!result) return false
      setRecoveryCodes(result.recoveryCodes)
      setNotice({
        tone: "success",
        title: "New backup codes are ready. The old codes no longer work.",
      })
      await refetch()
      return true
    },
    confirmPassword: async (password: string) => {
      const result = await attempt(() => confirmPasswordRequest(password))
      if (!result) return false
      setNeedsPassword(false)
      setNotice({
        tone: "success",
        title: "Password confirmed. You can try again.",
      })
      return true
    },
  }
}
