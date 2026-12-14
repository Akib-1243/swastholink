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
import { safeLocalRedirect } from "@/lib/auth/redirects"
import { accountPath, routes } from "@/lib/routes"

function LoginForm() {
  const searchParams = useSearchParams()
  const returnTo = safeLocalRedirect(
    searchParams.get("returnTo"),
    accountPath(routes.account.overview)
  )

  const [email, setEmail] = useState("")
  const [password, setPassword] = useState("")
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
      await apiClient.platform.auth.login({ email, password })
      const fragment = new URLSearchParams(window.location.hash.slice(1))
      const invitation = fragment.get("invitation")
      const replacement = fragment.get("email")
      if (Boolean(invitation) !== Boolean(replacement)) {
        const action = new URLSearchParams(
          invitation ? { invitation } : { email: replacement ?? "" }
        )
        window.location.assign(
          `${accountPath(routes.account.overview)}#${action}`
        )
      } else {
        window.location.assign(returnTo)
      }
    } catch (err) {
      if (err instanceof ApiError) {
        if (err.fieldErrors) setFieldErrors(err.fieldErrors)
        setError(
          err.status === 401
            ? "Invalid email or password."
            : err.status === 429
              ? "Too many sign-in attempts. Please wait a moment and try again."
              : err.message
        )
      } else {
        setError("Unable to sign in right now. Please try again.")
      }
      setPending(false)
    }
  }

  return (
    <Card className="w-full max-w-md">
      <CardHeader>
        <CardTitle className="text-xl">Sign in to SwasthoLink</CardTitle>
        <CardDescription>
          Enter your email and password to access your account.
        </CardDescription>
      </CardHeader>
      <form onSubmit={handleSubmit} noValidate className="flex flex-col gap-6">
        <CardContent className="space-y-4">
          {error ? <StatusBanner tone="error" title={error} /> : null}
          <div className="space-y-2">
            <Label htmlFor="login-email">Email address</Label>
            <Input
              id="login-email"
              type="email"
              autoComplete="email"
              required
              disabled={pending}
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              aria-invalid={Boolean(fieldErrors.email?.length)}
            />
            {fieldErrors.email?.[0] ? (
              <p className="text-xs text-destructive">{fieldErrors.email[0]}</p>
            ) : null}
          </div>
          <div className="space-y-2">
            <div className="flex items-center justify-between">
              <Label htmlFor="login-password">Password</Label>
              <Link
                href={routes.auth.forgotPassword}
                className="text-xs text-primary underline-offset-4 hover:underline"
              >
                Forgot password?
              </Link>
            </div>
            <PasswordInput
              id="login-password"
              autoComplete="current-password"
              required
              disabled={pending}
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              aria-invalid={Boolean(fieldErrors.password?.length)}
            />
            {fieldErrors.password?.[0] ? (
              <p className="text-xs text-destructive">
                {fieldErrors.password[0]}
              </p>
            ) : null}
          </div>
        </CardContent>
        <CardFooter className="flex flex-col gap-3">
          <Button type="submit" className="w-full" disabled={pending}>
            {pending ? "Signing in..." : "Sign in"}
          </Button>
          <p className="text-center text-sm text-muted-foreground">
            New to SwasthoLink?{" "}
            <Link
              href={routes.auth.register}
              className="font-medium text-primary underline-offset-4 hover:underline"
            >
              Create an account
            </Link>
          </p>
        </CardFooter>
      </form>
    </Card>
  )
}

export default function LoginPage() {
  return (
    <Suspense fallback={null}>
      <LoginForm />
    </Suspense>
  )
}
