"use client"

import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import Link from "next/link"
import { useSearchParams } from "next/navigation"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared"
import { useSubmit } from "@/hooks/use-submit"
import { routes } from "@/lib/routes"
import { resetPassword } from "../api/password"
import { AuthFormCard } from "./auth-form-card"
import { NewPasswordFields } from "./new-password-fields"

export function ResetPasswordForm() {
  const params = useSearchParams()
  const token = params.get("token") ?? ""
  const [email, setEmail] = useState(params.get("email") ?? "")
  const [password, setPassword] = useState("")
  const [confirmation, setConfirmation] = useState("")
  const [done, setDone] = useState(false)
  const { pending, error, submit } = useSubmit({
    fallback: "The reset link is invalid or expired. Request a new one.",
  })

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setDone(
      await submit(() =>
        resetPassword({
          email,
          token,
          password,
          password_confirmation: confirmation,
        })
      )
    )
  }

  return (
    <AuthFormCard
      title="Choose a new password"
      description="Resetting your password signs out all existing sessions."
      error={error}
      onSubmit={handleSubmit}
      footer={
        <>
          {!done ? (
            <Button
              type="submit"
              className="w-full"
              disabled={pending || !token}
            >
              {pending ? "Updating password..." : "Reset password"}
            </Button>
          ) : null}
          <Link
            href={routes.auth.login}
            className="text-sm text-primary underline-offset-4 hover:underline"
          >
            Return to sign in
          </Link>
        </>
      }
    >
      {done ? (
        <StatusBanner
          tone="success"
          title="Password updated"
          description="You can now sign in with your new password."
        />
      ) : (
        <>
          <FormField id="reset-email" label="Email address">
            <Input
              id="reset-email"
              type="email"
              autoComplete="email"
              required
              disabled={pending}
              value={email}
              onChange={(e) => setEmail(e.target.value)}
            />
          </FormField>
          <NewPasswordFields
            idPrefix="reset"
            label="New password"
            confirmLabel="Confirm new password"
            disabled={pending}
            password={password}
            confirmation={confirmation}
            onPasswordChange={setPassword}
            onConfirmationChange={setConfirmation}
          />
        </>
      )}
    </AuthFormCard>
  )
}
