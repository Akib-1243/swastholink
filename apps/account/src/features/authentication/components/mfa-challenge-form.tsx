"use client"

import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import Link from "next/link"
import { useSearchParams } from "next/navigation"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared"
import { safeLocalRedirect } from "@/lib/auth/redirects"
import { accountPath, routes } from "@/lib/routes"
import { useMfaChallenge } from "../hooks/use-mfa-challenge"
import { loginDestination } from "../utils/login-destination"
import { AuthFormCard } from "./auth-form-card"

export function MfaChallengeForm() {
  const searchParams = useSearchParams()
  const returnTo = safeLocalRedirect(
    searchParams.get("returnTo"),
    accountPath(routes.account.overview)
  )
  const [code, setCode] = useState("")
  const { pending, error, fieldErrors, submit } = useMfaChallenge()

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const session = await submit(code)
    if (session) {
      window.location.assign(loginDestination(window.location.hash, returnTo))
    }
  }

  return (
    <AuthFormCard
      title="Two-step verification"
      description="Enter the 6-digit code from your authenticator app, or one of your backup codes."
      error={error}
      onSubmit={handleSubmit}
      footer={
        <>
          <Button
            loading={pending}
            type="submit"
            className="w-full"
            disabled={pending}
          >
            {pending ? "Verifying..." : "Verify and sign in"}
          </Button>
          <p className="text-center text-sm text-muted-foreground">
            Wrong account or lost your phone?{" "}
            <Link
              href={routes.auth.login}
              className="font-medium text-primary underline-offset-4 hover:underline"
            >
              Sign in again
            </Link>
          </p>
        </>
      }
    >
      <FormField
        id="mfa-code"
        label="Verification code"
        error={fieldErrors.code?.[0]}
      >
        <Input
          id="mfa-code"
          type="text"
          autoComplete="one-time-code"
          required
          disabled={pending}
          value={code}
          onChange={(e) => setCode(e.target.value)}
          aria-invalid={Boolean(fieldErrors.code?.length)}
        />
      </FormField>
    </AuthFormCard>
  )
}
