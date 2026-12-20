"use client"

import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import Link from "next/link"
import { useSearchParams } from "next/navigation"
import { useEffect, useState, type FormEvent } from "react"
import { FormField } from "@/components/shared"
import { safeLocalRedirect } from "@/lib/auth/redirects"
import { accountPath, routes } from "@/lib/routes"
import { useLogin } from "../hooks/use-account-access"
import {
  loginDestination,
  mfaChallengeDestination,
} from "../utils/login-destination"
import { AuthFormCard } from "./auth-form-card"

export interface LoginFormProps {
  /** Already signed in: go straight on to where sign-in would have led. */
  readonly signedIn?: boolean
}

export function LoginForm({ signedIn = false }: LoginFormProps) {
  const searchParams = useSearchParams()
  const returnTo = safeLocalRedirect(
    searchParams.get("returnTo"),
    accountPath(routes.account.overview)
  )
  useEffect(() => {
    if (signedIn) {
      window.location.replace(loginDestination(window.location.hash, returnTo))
    }
  }, [signedIn, returnTo])
  const [email, setEmail] = useState("")
  const [password, setPassword] = useState("")
  const { pending, error, fieldErrors, submit } = useLogin()

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const result = await submit({ email, password })
    if (!result) return
    if ("status" in result) {
      window.location.assign(
        mfaChallengeDestination(returnTo, window.location.hash)
      )
      return
    }
    window.location.assign(loginDestination(window.location.hash, returnTo))
  }

  return (
    <AuthFormCard
      title="Sign in to SwasthoLink"
      description="Enter your email and password to access your account."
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
