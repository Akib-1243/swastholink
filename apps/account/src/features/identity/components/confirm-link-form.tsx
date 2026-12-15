"use client"

import { Button } from "@swastholink/ui/components/button"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useState, type FormEvent } from "react"
import { confirmLink } from "../api/confirm-link"
import { readConfirmLink } from "../utils/read-confirm-link"

const successMessages = {
  invitation:
    "Invitation accepted. Your workspace is available in Memberships.",
  email: "Email updated. Sign in with your new address.",
} as const

/** Completes the invitation or email change named in the link's URL fragment. */
export function ConfirmLinkForm() {
  const [pending, setPending] = useState(false)
  const [success, setSuccess] = useState<string | null>(null)
  const [failed, setFailed] = useState(false)

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const form = event.currentTarget
    const password = String(new FormData(form).get("password") ?? "")
    setPending(true)
    setFailed(false)
    try {
      const link = readConfirmLink(window.location.hash)
      if (!link) throw new Error("Invalid link")
      await confirmLink(link, password)
      setSuccess(successMessages[link.kind])
      window.history.replaceState(null, "", window.location.pathname)
    } catch {
      setFailed(true)
    } finally {
      form.reset()
      setPending(false)
    }
  }

  if (success) return <StatusBanner tone="success" title={success} />
  return (
    <form className="grid gap-4" onSubmit={handleSubmit}>
      <label className="grid gap-2 text-sm font-medium">
        Current password (required for email changes)
        <PasswordInput name="password" autoComplete="current-password" />
      </label>
      {failed ? (
        <StatusBanner
          tone="error"
          title="Could not confirm. Check the signed-in account and password, or request a new link."
        />
      ) : null}
      <Button type="submit" className="justify-self-start" disabled={pending}>
        {pending ? "Working…" : "Confirm"}
      </Button>
    </form>
  )
}
