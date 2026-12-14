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
import { useState, type FormEvent } from "react"
import { apiClient } from "@/lib/api/client"
import { accountPath, routes } from "@/lib/routes"

export default function RegisterPage() {
  const [name, setName] = useState("")
  const [email, setEmail] = useState("")
  const [password, setPassword] = useState("")
  const [confirmation, setConfirmation] = useState("")
  const [pending, setPending] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const [fieldErrors, setFieldErrors] = useState<
    Readonly<Record<string, readonly string[]>>
  >({})

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setPending(true)
    setError(null)
    setFieldErrors({})

    try {
      await apiClient.platform.auth.register({
        name,
        email,
        password,
        password_confirmation: confirmation,
      })
      window.location.assign(accountPath(routes.onboarding.accountType))
    } catch (err) {
      if (err instanceof ApiError) {
        if (err.fieldErrors) setFieldErrors(err.fieldErrors)
        setError(err.message)
      } else {
        setError("Unable to create your account. Please try again.")
      }
      setPending(false)
    }
  }

  return (
    <Card className="w-full max-w-md">
      <CardHeader>
        <CardTitle className="text-xl">
          Create your SwasthoLink account
        </CardTitle>
        <CardDescription>
          One identity for your personal health records, clinical practice, or
          healthcare organization.
        </CardDescription>
      </CardHeader>
      <form onSubmit={handleSubmit} noValidate className="flex flex-col gap-6">
        <CardContent className="space-y-4">
          {error ? <StatusBanner tone="error" title={error} /> : null}
          <div className="space-y-2">
            <Label htmlFor="register-name">Full name</Label>
            <Input
              id="register-name"
              autoComplete="name"
              maxLength={150}
              required
              disabled={pending}
              value={name}
              onChange={(e) => setName(e.target.value)}
            />
            {fieldErrors.name?.[0] ? (
              <p className="text-xs text-destructive">{fieldErrors.name[0]}</p>
            ) : null}
          </div>
          <div className="space-y-2">
            <Label htmlFor="register-email">Email address</Label>
            <Input
              id="register-email"
              type="email"
              autoComplete="email"
              maxLength={254}
              required
              disabled={pending}
              value={email}
              onChange={(e) => setEmail(e.target.value)}
            />
            {fieldErrors.email?.[0] ? (
              <p className="text-xs text-destructive">{fieldErrors.email[0]}</p>
            ) : null}
          </div>
          <div className="space-y-2">
            <Label htmlFor="register-password">Password</Label>
            <PasswordInput
              id="register-password"
              autoComplete="new-password"
              minLength={15}
              maxLength={72}
              required
              disabled={pending}
              value={password}
              onChange={(e) => setPassword(e.target.value)}
            />
            <p className="text-xs text-muted-foreground">
              Use at least 15 characters (maximum 72 bytes).
            </p>
            {fieldErrors.password?.[0] ? (
              <p className="text-xs text-destructive">
                {fieldErrors.password[0]}
              </p>
            ) : null}
          </div>
          <div className="space-y-2">
            <Label htmlFor="register-confirm">Confirm password</Label>
            <PasswordInput
              id="register-confirm"
              autoComplete="new-password"
              minLength={15}
              maxLength={72}
              required
              disabled={pending}
              value={confirmation}
              onChange={(e) => setConfirmation(e.target.value)}
            />
          </div>
        </CardContent>
        <CardFooter className="flex flex-col gap-3">
          <Button type="submit" className="w-full" disabled={pending}>
            {pending ? "Creating account..." : "Create account"}
          </Button>
          <p className="text-center text-sm text-muted-foreground">
            Already have an account?{" "}
            <Link
              href={routes.auth.login}
              className="font-medium text-primary underline-offset-4 hover:underline"
            >
              Sign in
            </Link>
          </p>
        </CardFooter>
      </form>
    </Card>
  )
}
