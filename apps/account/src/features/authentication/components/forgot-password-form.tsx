"use client"

import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import Link from "next/link"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared"
import { useSubmit } from "@/hooks/use-submit"
import { routes } from "@/lib/routes"
import { requestPasswordReset } from "../api/password"
import { AuthFormCard } from "./auth-form-card"

export function ForgotPasswordForm() {
  const [email, setEmail] = useState("")
  const [submitted, setSubmitted] = useState(false)
  const { pending, error, submit } = useSubmit({
    fallback: "Unable to process recovery request. Please try again.",
  })

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setSubmitted(await submit(() => requestPasswordReset(email)))
  }

  return (
    <AuthFormCard
      title="Reset your password"
      description="Enter your email address and we will issue recovery instructions if an account matches."
      error={error}
      onSubmit={handleSubmit}
      footer={
        <>
          {!submitted ? (
            <Button type="submit" className="w-full" disabled={pending}>
              {pending ? "Submitting..." : "Send recovery instructions"}
            </Button>
          ) : null}
          <Link
            href={routes.auth.login}
            className="text-sm text-primary underline-offset-4 hover:underline"
          >
            Back to sign in
          </Link>
        </>
      }
    >
      {submitted ? (
        <StatusBanner
          tone="success"
          title="Recovery request received"
          description="If an account matches that email address, recovery instructions have been issued."
        />
      ) : (
        <FormField id="forgot-email" label="Email address">
          <Input
            id="forgot-email"
            type="email"
            autoComplete="email"
            required
            disabled={pending}
            value={email}
            onChange={(e) => setEmail(e.target.value)}
          />
        </FormField>
      )}
    </AuthFormCard>
  )
}
