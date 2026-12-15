import { ApiError } from "@swastholink/api-client"
import { useSearchParams } from "next/navigation"
import { useEffect, useState } from "react"
import { resendEmailVerification, verifyEmail } from "../api/email-verification"
import type { EmailVerificationStatus } from "../types/email-verification"

/** Verifies the signed link in the URL, if there is one, and can send a new link. */
export function useEmailVerification() {
  const params = useSearchParams()
  const id = params.get("id")
  const hash = params.get("hash")
  const expires = params.get("expires")
  const signature = params.get("signature")
  const hasLink = Boolean(id && hash && expires && signature)

  const [status, setStatus] = useState<EmailVerificationStatus>(
    hasLink ? "verifying" : "idle"
  )
  const [message, setMessage] = useState<string | null>(null)
  const [pending, setPending] = useState(false)

  useEffect(() => {
    if (!id || !hash || !expires || !signature) return
    let active = true
    verifyEmail({ id, hash, expires: Number(expires), signature })
      .then(() => {
        if (active) {
          setStatus("verified")
          setMessage("Your email address has been verified.")
        }
      })
      .catch((err: unknown) => {
        if (active) {
          setStatus("error")
          setMessage(
            err instanceof ApiError
              ? err.message
              : "Verification failed. Request a new link."
          )
        }
      })
    return () => {
      active = false
    }
  }, [id, hash, expires, signature])

  async function resend() {
    setPending(true)
    setMessage(null)
    try {
      const result = await resendEmailVerification()
      if (result.emailVerified) {
        setStatus("verified")
        setMessage("Your email address is already verified.")
      } else {
        setStatus("resent")
        setMessage(
          result.message ?? "Verification instructions have been issued."
        )
      }
    } catch (err) {
      setStatus("error")
      setMessage(
        err instanceof ApiError
          ? err.message
          : "Could not resend verification instructions."
      )
    } finally {
      setPending(false)
    }
  }

  return { status, message, pending, resend }
}
