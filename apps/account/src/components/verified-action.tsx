"use client"

import { useState, type FormEvent } from "react"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { apiClient } from "@/lib/api/client"

type Props = { workspaceId?: string; confirmation?: boolean }
export function VerifiedAction({ workspaceId, confirmation }: Props) {
  const [pending, setPending] = useState(false)
  const [message, setMessage] = useState("")
  const [failed, setFailed] = useState(false)

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const form = event.currentTarget
    const values = new FormData(form)
    const email = String(values.get("email") ?? "").trim()
    const password = String(values.get("password") ?? "")
    const actions = apiClient.platform.governance
    setPending(true)
    setMessage("")
    setFailed(false)
    try {
      if (confirmation) {
        const fragment = new URLSearchParams(window.location.hash.slice(1))
        const invitation = fragment.get("invitation")
        const replacement = fragment.get("email")
        if (invitation && !replacement) {
          await actions.acceptInvitation(invitation)
          setMessage(
            "Invitation accepted. Your workspace is available in Memberships."
          )
        } else if (replacement && !invitation) {
          await apiClient.platform.auth.confirmPassword(password)
          await actions.confirmEmail(replacement)
          setMessage("Email updated. Sign in with your new address.")
        } else {
          throw new Error("Invalid link")
        }
        window.history.replaceState(null, "", window.location.pathname)
      } else {
        await apiClient.platform.auth.confirmPassword(password)
        if (workspaceId) {
          await actions.invite(workspaceId, email)
          setMessage("Invitation sent. The link expires in seven days.")
        } else {
          await actions.changeEmail(email)
          setMessage(
            "Check the new inbox. Your current address stays active until you confirm the change."
          )
        }
      }
    } catch {
      setFailed(true)
      setMessage(
        confirmation
          ? "Could not confirm. Check the signed-in account and password, or request a new link."
          : "Could not send the link. Check your password, verified email and access before trying again."
      )
    } finally {
      form.reset()
      setPending(false)
    }
  }

  if (message && !failed && confirmation)
    return <StatusBanner tone="success" title={message} />
  return (
    <form className="grid gap-4" onSubmit={submit}>
      {!confirmation && (
        <label className="grid gap-2 text-sm font-medium">
          {workspaceId ? "Invite by email" : "New email address"}
          <Input
            name="email"
            type="email"
            autoComplete="off"
            required
            maxLength={254}
          />
        </label>
      )}
      <label className="grid gap-2 text-sm font-medium">
        Current password{confirmation ? " (required for email changes)" : ""}
        <PasswordInput
          name="password"
          autoComplete="current-password"
          required={!confirmation}
        />
      </label>
      {message && (
        <StatusBanner tone={failed ? "error" : "success"} title={message} />
      )}
      <Button type="submit" className="justify-self-start" disabled={pending}>
        {pending
          ? "Working…"
          : confirmation
            ? "Confirm"
            : workspaceId
              ? "Send invitation"
              : "Verify new address"}
      </Button>
    </form>
  )
}
