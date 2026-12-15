"use client"

import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import Link from "next/link"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared"
import { useSubmit } from "@/hooks/use-submit"
import { accountPath, routes } from "@/lib/routes"
import { register } from "../api/account-access"
import { AuthFormCard } from "./auth-form-card"
import { NewPasswordFields } from "./new-password-fields"

export function RegisterForm() {
  const [name, setName] = useState("")
  const [email, setEmail] = useState("")
  const [password, setPassword] = useState("")
  const [confirmation, setConfirmation] = useState("")
  const { pending, error, fieldErrors, submit } = useSubmit({
    fallback: "Unable to create your account. Please try again.",
    navigates: true,
  })

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (
      await submit(() =>
        register({ name, email, password, password_confirmation: confirmation })
      )
    ) {
      window.location.assign(accountPath(routes.auth.verifyEmail))
    }
  }

  return (
    <AuthFormCard
      title="Create your SwasthoLink account"
      description="One identity for your personal health records, clinical practice, or healthcare organization."
      error={error}
      onSubmit={handleSubmit}
      footer={
        <>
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
        </>
      }
    >
      <FormField
        id="register-name"
        label="Full name"
        error={fieldErrors.name?.[0]}
      >
        <Input
          id="register-name"
          autoComplete="name"
          maxLength={150}
          required
          disabled={pending}
          value={name}
          onChange={(e) => setName(e.target.value)}
        />
      </FormField>
      <FormField
        id="register-email"
        label="Email address"
        error={fieldErrors.email?.[0]}
      >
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
      </FormField>
      <NewPasswordFields
        idPrefix="register"
        label="Password"
        confirmLabel="Confirm password"
        hint="Use at least 15 characters (maximum 72 bytes)."
        error={fieldErrors.password?.[0]}
        disabled={pending}
        password={password}
        confirmation={confirmation}
        onPasswordChange={setPassword}
        onConfirmationChange={setConfirmation}
      />
    </AuthFormCard>
  )
}
