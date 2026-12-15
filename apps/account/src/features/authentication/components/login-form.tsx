"use client"

import type { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import Link from "next/link"
import { useSearchParams } from "next/navigation"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared"
import { useSubmit } from "@/hooks/use-submit"
import { safeLocalRedirect } from "@/lib/auth/redirects"
import { accountPath, routes } from "@/lib/routes"
import { login } from "../api/account-access"
import { loginDestination } from "../utils/login-destination"
import { AuthFormCard } from "./auth-form-card"

function describeLoginError(error: ApiError) {
  if (error.status === 401) return "Invalid email or password."
  if (error.status === 429)
    return "Too many sign-in attempts. Please wait a moment and try again."
  return error.message
}

export function LoginForm() {
  const searchParams = useSearchParams()
  const returnTo = safeLocalRedirect(
    searchParams.get("returnTo"),
    accountPath(routes.account.overview)
  )
  const [email, setEmail] = useState("")
  const [password, setPassword] = useState("")
  const { pending, error, fieldErrors, submit } = useSubmit({
    fallback: "Unable to sign in right now. Please try again.",
    describe: describeLoginError,
    navigates: true,
  })

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (await submit(() => login({ email, password }))) {
      window.location.assign(loginDestination(window.location.hash, returnTo))
    }
  }

  return (
    <AuthFormCard
      title="Sign in to SwasthoLink"
      description="Enter your email and password to access your account."
      error={error}
      onSubmit={handleSubmit}
      footer={
        <>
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
        </>
      }
    >
      <FormField
        id="login-email"
        label="Email address"
        error={fieldErrors.email?.[0]}
      >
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
      </FormField>
      <FormField
        id="login-password"
        label="Password"
        error={fieldErrors.password?.[0]}
        labelAction={
          <Link
            href={routes.auth.forgotPassword}
            className="text-xs text-primary underline-offset-4 hover:underline"
          >
            Forgot password?
          </Link>
        }
      >
        <PasswordInput
          id="login-password"
          autoComplete="current-password"
          required
          disabled={pending}
          value={password}
          onChange={(e) => setPassword(e.target.value)}
          aria-invalid={Boolean(fieldErrors.password?.length)}
        />
      </FormField>
    </AuthFormCard>
  )
}
