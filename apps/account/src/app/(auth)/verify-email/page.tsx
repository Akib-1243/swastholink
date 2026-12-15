"use client"

import { ApiError } from "@swastholink/api-client"
import { Button, ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useSearchParams } from "next/navigation"
import { Suspense, useEffect, useState } from "react"
import { apiClient } from "@/lib/api/client"
import { accountPath, routes } from "@/lib/routes"

function VerifyEmailContent() {
  const params = useSearchParams()
  const id = params.get("id")
  const hash = params.get("hash")
  const expires = params.get("expires")
  const signature = params.get("signature")
  const hasChallenge = Boolean(id && hash && expires && signature)

  const [status, setStatus] = useState<
    "idle" | "verifying" | "verified" | "resent" | "error"
  >(hasChallenge ? "verifying" : "idle")
  const [message, setMessage] = useState<string | null>(null)
  const [pending, setPending] = useState(false)

  useEffect(() => {
    if (!id || !hash || !expires || !signature) return
    let active = true
    apiClient.platform.auth
      .verifyEmail({
        id,
        hash,
        expires: Number(expires),
        signature,
      })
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

  async function handleResend() {
    setPending(true)
    setMessage(null)
    try {
      const res = await apiClient.platform.auth.resendEmailVerification()
      if (res.emailVerified) {
        setStatus("verified")
        setMessage("Your email address is already verified.")
      } else {
        setStatus("resent")
        setMessage(res.message ?? "Verification instructions have been issued.")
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

  return (
    <Card className="w-full max-w-md">
      <CardHeader>
        <CardTitle className="text-xl">Verify your email</CardTitle>
        <CardDescription>
          Open the link we emailed you to confirm your address. You need this
          before enrolling as a patient, professional, or organization.
        </CardDescription>
      </CardHeader>
      <CardContent className="space-y-4">
        {status === "verified" ? (
          <StatusBanner
            tone="success"
            title="Email verified"
            description={message ?? undefined}
          />
        ) : null}
        {status === "resent" ? (
          <StatusBanner
            tone="info"
            title="Verification link sent"
            description={message ?? undefined}
          />
        ) : null}
        {status === "error" && message ? (
          <StatusBanner tone="error" title={message} />
        ) : null}
        {status === "verifying" ? (
          <StatusBanner tone="info" title="Verifying your email link..." />
        ) : null}
      </CardContent>
      <CardFooter className="flex flex-col gap-3">
        {status === "verified" ? (
          <ButtonLink
            href={accountPath(routes.account.overview)}
            className="w-full"
          >
            Continue to overview
          </ButtonLink>
        ) : (
          <Button
            type="button"
            className="w-full"
            disabled={pending || status === "verifying"}
            onClick={handleResend}
          >
            {pending ? "Sending..." : "Resend verification email"}
          </Button>
        )}
      </CardFooter>
    </Card>
  )
}

export default function VerifyEmailPage() {
  return (
    <Suspense fallback={null}>
      <VerifyEmailContent />
    </Suspense>
  )
}
