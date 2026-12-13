"use client"

import { Button } from "@swastholink/ui/components/button"
import { buildLoginRedirectUrl } from "@swastholink/auth"
import { icons } from "@swastholink/ui/icons"
import { useState } from "react"
import { siteConfig } from "@/config/site"

export interface SignOutButtonProps {
  readonly className?: string
  readonly iconOnly?: boolean
}

/**
 * Clears the local session and returns the user to the Account sign-in page.
 */
export function SignOutButton({
  className,
  iconOnly = false,
}: SignOutButtonProps) {
  const [pending, setPending] = useState(false)
  const LogOutIcon = icons["log-out"]

  async function handleSignOut() {
    setPending(true)

    try {
      await fetch("/api/auth/sign-out", {
        method: "POST",
        credentials: "same-origin",
      })
    } catch {
      // The redirect below still applies when the request cannot be sent.
    }

    window.location.assign(
      buildLoginRedirectUrl({ accountOrigin: siteConfig.accountUrl })
    )
  }

  return (
    <Button
      variant="ghost"
      size={iconOnly ? "icon-sm" : "sm"}
      className={className}
      onClick={handleSignOut}
      disabled={pending}
      aria-label={iconOnly ? "Sign out" : undefined}
    >
      <LogOutIcon className="size-4" aria-hidden="true" />
      {iconOnly ? null : <span>Sign out</span>}
    </Button>
  )
}
