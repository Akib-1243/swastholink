"use client"

import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared"
import { useSubmit } from "@/hooks/use-submit"
import { updatePassword } from "../api/password"
import { NewPasswordFields } from "./new-password-fields"

export function ChangePasswordForm() {
  const [currentPassword, setCurrentPassword] = useState("")
  const [password, setPassword] = useState("")
  const [confirmation, setConfirmation] = useState("")
  const [saved, setSaved] = useState(false)
  const { pending, error, fieldErrors, submit } = useSubmit({
    fallback: "Unable to update password right now.",
  })

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setSaved(false)
    const updated = await submit(() =>
      updatePassword({
        current_password: currentPassword,
        password,
        password_confirmation: confirmation,
      })
    )
    if (!updated) return
    setCurrentPassword("")
    setPassword("")
    setConfirmation("")
    setSaved(true)
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Update password</CardTitle>
        <CardDescription>
          Use at least 15 characters and at most 72 bytes.
        </CardDescription>
      </CardHeader>
      <form onSubmit={handleSubmit} noValidate className="flex flex-col gap-6">
        <CardContent className="space-y-4">
          {saved ? (
            <StatusBanner
              tone="success"
              title="Password updated"
              description="All other sessions have been signed out."
            />
          ) : null}
          {error ? <StatusBanner tone="error" title={error} /> : null}
          <FormField
            id="current-password"
            label="Current password"
            error={fieldErrors.current_password?.[0]}
          >
            <PasswordInput
              id="current-password"
              autoComplete="current-password"
              required
              disabled={pending}
              value={currentPassword}
              onChange={(e) => setCurrentPassword(e.target.value)}
            />
          </FormField>
          <NewPasswordFields
            idPrefix="new"
            label="New password"
            confirmLabel="Confirm new password"
            error={fieldErrors.password?.[0]}
            disabled={pending}
            password={password}
            confirmation={confirmation}
            onPasswordChange={setPassword}
            onConfirmationChange={setConfirmation}
          />
        </CardContent>
        <CardFooter>
          <Button type="submit" disabled={pending}>
            {pending ? "Updating..." : "Update password"}
          </Button>
        </CardFooter>
      </form>
    </Card>
  )
}
