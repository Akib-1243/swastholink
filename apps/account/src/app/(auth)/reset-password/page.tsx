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
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import Link from "next/link"
import { useSearchParams } from "next/navigation"
import { Suspense, useState, type FormEvent } from "react"
import { apiClient } from "@/lib/api/client"
import { routes } from "@/lib/routes"

function ResetPasswordForm() {
  const params = useSearchParams()
  const [email, setEmail] = useState(params.get("email") ?? "")
  const token = params.get("token") ?? ""
  const [password, setPassword] = useState("")
  const [confirmation, setConfirmation] = useState("")
  const [pending, setPending] = useState(false)
  const [done, setDone] = useState(false)
  const [error, setError] = useState<string | null>(null)

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setPending(true)
    setError(null)

    try {
      await apiClient.platform.auth.resetPassword({
        email,
        token,
        password,
        password_confirmation: confirmation,
      })
      setDone(true)
    } catch (err) {
      setError(
        err instanceof ApiError
          ? err.message
          : "The reset link is invalid or expired. Request a new one."
      )
    } finally {
      setPending(false)
    }
  }

  return (
    <Card className="w-full max-w-md">
      <CardHeader>
        <CardTitle className="text-xl">Choose a new password</CardTitle>
        <CardDescription>
          Resetting your password signs out all existing sessions.
        </CardDescription>
      </CardHeader>
      <form onSubmit={handleSubmit} noValidate className="flex flex-col gap-6">
        <CardContent className="space-y-4">
          {error ? <StatusBanner tone="error" title={error} /> : null}
          {done ? (
            <StatusBanner
              tone="success"
              title="Password updated"
              description="You can now sign in with your new password."
            />
          ) : (
            <>
              <div className="space-y-2">
                <Label htmlFor="reset-email">Email address</Label>
                <Input
                  id="reset-email"
                  type="email"
                  autoComplete="email"
                  required
                  disabled={pending}
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                />
              </div>
              <div className="space-y-2">
                <Label htmlFor="reset-password">New password</Label>
                <PasswordInput
                  id="reset-password"
                  autoComplete="new-password"
                  minLength={15}
                  maxLength={72}
                  required
                  disabled={pending}
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                />
              </div>
              <div className="space-y-2">
                <Label htmlFor="reset-confirm">Confirm new password</Label>
                <PasswordInput
                  id="reset-confirm"
                  autoComplete="new-password"
                  minLength={15}
                  maxLength={72}
                  required
                  disabled={pending}
                  value={confirmation}
                  onChange={(e) => setConfirmation(e.target.value)}
                />
              </div>
            </>
          )}
        </CardContent>
        <CardFooter className="flex flex-col gap-3">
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
        </CardFooter>
      </form>
    </Card>
  )
}

export default function ResetPasswordPage() {
  return (
    <Suspense fallback={null}>
      <ResetPasswordForm />
    </Suspense>
  )
}
