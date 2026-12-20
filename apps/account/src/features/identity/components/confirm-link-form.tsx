"use client"

import { Button } from "@swastholink/ui/components/button"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import type { FormEvent } from "react"
import { useConfirmLink } from "../hooks/use-confirm-link"

const successMessages = {
  invitation:
    "Invitation accepted. Your workspace is available in Memberships.",
  email: "Email updated. Sign in with your new address.",
} as const

/** Completes the invitation or email change named in the link's URL fragment. */
export function ConfirmLinkForm() {
  const { mutate, data: confirmed, isPending, isError } = useConfirmLink()

  function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const form = event.currentTarget
    const password = String(new FormData(form).get("password") ?? "")
    mutate(password, { onSettled: () => form.reset() })
  }

  if (confirmed)
    return <StatusBanner tone="success" title={successMessages[confirmed]} />
  return (
    <form className="grid gap-4" onSubmit={handleSubmit}>
      <label className="grid gap-2 text-sm font-medium">
        Current password (required for email changes)
        <PasswordInput name="password" autoComplete="current-password" />
      </label>
      {isError ? (
        <StatusBanner
          tone="error"
          title="Could not confirm. Check the signed-in account and password, or request a new link."
        />
      ) : null}
      <Button
        loading={isPending}
        type="submit"
        className="justify-self-start"
        disabled={isPending}
      >
        {isPending ? "Working…" : "Confirm"}
      </Button>
    </form>
  )
}
