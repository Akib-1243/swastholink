"use client"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Label } from "@swastholink/ui/components/label"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useState, type FormEvent } from "react"
import { apiClient } from "@/lib/api/client"

export default function SecurityPasswordPage() {
  const [currentPassword, setCurrentPassword] = useState("")
  const [password, setPassword] = useState("")
  const [confirmation, setConfirmation] = useState("")
  const [pending, setPending] = useState(false)
  const [saved, setSaved] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const [fieldErrors, setFieldErrors] = useState<
    Readonly<Record<string, readonly string[]>>
  >({})

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setPending(true)
    setSaved(false)
    setError(null)
    setFieldErrors({})

    try {
      await apiClient.platform.auth.updatePassword({
        current_password: currentPassword,
        password,
        password_confirmation: confirmation,
      })
      setCurrentPassword("")
      setPassword("")
      setConfirmation("")
      setSaved(true)
    } catch (err) {
      if (err instanceof ApiError) {
        if (err.fieldErrors) setFieldErrors(err.fieldErrors)
        setError(err.message)
      } else {
        setError("Unable to update password right now.")
      }
    } finally {
      setPending(false)
    }
  }

  return (
    <div className="mx-auto max-w-2xl space-y-6">
      <PageHeader
        title="Password"
        description="Changing your password automatically revokes all other active sessions."
      />
      <Card>
        <CardHeader>
          <CardTitle className="text-base">Update password</CardTitle>
          <CardDescription>
            Choose a strong password between 12 and 72 characters.
          </CardDescription>
        </CardHeader>
        <form
          onSubmit={handleSubmit}
          noValidate
          className="flex flex-col gap-6"
        >
          <CardContent className="space-y-4">
            {saved ? (
              <StatusBanner
                tone="success"
                title="Password updated"
                description="All other sessions have been signed out."
              />
            ) : null}
            {error ? <StatusBanner tone="error" title={error} /> : null}
            <div className="space-y-2">
              <Label htmlFor="current-password">Current password</Label>
              <PasswordInput
                id="current-password"
                autoComplete="current-password"
                required
                disabled={pending}
                value={currentPassword}
                onChange={(e) => setCurrentPassword(e.target.value)}
              />
              {fieldErrors.current_password?.[0] ? (
                <p className="text-xs text-destructive">
                  {fieldErrors.current_password[0]}
                </p>
              ) : null}
            </div>
            <div className="space-y-2">
              <Label htmlFor="new-password">New password</Label>
              <PasswordInput
                id="new-password"
                autoComplete="new-password"
                minLength={12}
                maxLength={72}
                required
                disabled={pending}
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
              {fieldErrors.password?.[0] ? (
                <p className="text-xs text-destructive">
                  {fieldErrors.password[0]}
                </p>
              ) : null}
            </div>
            <div className="space-y-2">
              <Label htmlFor="confirm-password">Confirm new password</Label>
              <PasswordInput
                id="confirm-password"
                autoComplete="new-password"
                minLength={12}
                maxLength={72}
                required
                disabled={pending}
                value={confirmation}
                onChange={(e) => setConfirmation(e.target.value)}
              />
            </div>
          </CardContent>
          <CardFooter>
            <Button type="submit" disabled={pending}>
              {pending ? "Updating..." : "Update password"}
            </Button>
          </CardFooter>
        </form>
      </Card>
    </div>
  )
}
