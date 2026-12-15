import { ApiError } from "@swastholink/api-client"
import type { VerificationRejectionReason } from "@swastholink/contracts"
import { useState } from "react"
import { confirmPassword } from "@/lib/api/confirm-password"
import {
  approveVerification,
  rejectVerification,
} from "../api/decide-verification"
import type { ReviewNotice } from "../types/verification-review"

/** Approve and reject, including the password step the API may ask for. */
export function useVerificationDecision(onDecided: () => void) {
  const [pendingId, setPendingId] = useState<string | null>(null)
  const [needsPassword, setNeedsPassword] = useState(false)
  const [confirming, setConfirming] = useState(false)
  const [notice, setNotice] = useState<ReviewNotice | null>(null)

  function fail(err: unknown, fallback: string) {
    setNotice({
      tone: "error",
      title: err instanceof ApiError ? err.message : fallback,
    })
  }

  async function decide(
    id: string,
    decision: "approved" | "rejected",
    submit: () => Promise<unknown>
  ) {
    setPendingId(id)
    setNotice(null)
    try {
      await submit()
      setNeedsPassword(false)
      setNotice({ tone: "success", title: `Verification request ${decision}.` })
      onDecided()
    } catch (err) {
      if (err instanceof ApiError && err.status === 403) setNeedsPassword(true)
      fail(err, "The decision could not be saved.")
    } finally {
      setPendingId(null)
    }
  }

  async function unlock(password: string) {
    setConfirming(true)
    setNotice(null)
    try {
      await confirmPassword(password)
      setNeedsPassword(false)
      setNotice({
        tone: "success",
        title: "Password confirmed. You can now decide requests.",
      })
    } catch (err) {
      fail(err, "Your password could not be confirmed.")
    } finally {
      setConfirming(false)
    }
  }

  return {
    pendingId,
    needsPassword,
    confirming,
    notice,
    unlock,
    approve: (id: string) =>
      decide(id, "approved", () => approveVerification(id)),
    reject: (id: string, reason: VerificationRejectionReason) =>
      decide(id, "rejected", () => rejectVerification(id, reason)),
  }
}
