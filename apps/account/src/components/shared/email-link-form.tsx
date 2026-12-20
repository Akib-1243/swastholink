"use client"

import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useState, type FormEvent } from "react"

/** Confirms the current password, then emails a link to the given address. */
export function EmailLinkForm({
  label,
  submitLabel,
  successMessage,
  onSend,
}: {
  readonly label: string
  readonly submitLabel: string
  readonly successMessage: string
  readonly onSend: (email: string, password: string) => Promise<unknown>
}) {
  const [pending, setPending] = useState(false)
  const [result, setResult] = useState<"sent" | "failed" | null>(null)

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const form = event.currentTarget
    const values = new FormData(form)
    setPending(true)
    setResult(null)
    try {
      await onSend(
        String(values.get("email") ?? "").trim(),
        String(values.get("password") ?? "")
      )
      setResult("sent")
    } catch {
      setResult("failed")
    } finally {
      form.reset()
      setPending(false)
    }
  }

  return (
    <form className="grid gap-4" onSubmit={handleSubmit}>
      <label className="grid gap-2 text-sm font-medium">
        {label}
        <Input
          name="email"
          type="email"
          autoComplete="off"
          required
          maxLength={254}
        />
      </label>
      <label className="grid gap-2 text-sm font-medium">
        Current password
        <PasswordInput
          name="password"
          autoComplete="current-password"
          required
        />
      </label>
      {result === "sent" ? (
        <StatusBanner tone="success" title={successMessage} />
      ) : null}
      {result === "failed" ? (
        <StatusBanner
          tone="error"
          title="Could not send the link. Check your password, verified email and access before trying again."
        />
      ) : null}
      <Button
        loading={pending}
        type="submit"
        className="justify-self-start"
        disabled={pending}
      >
        {pending ? "Working…" : submitLabel}
      </Button>
    </form>
  )
}
