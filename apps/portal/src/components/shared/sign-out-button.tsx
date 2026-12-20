"use client"

import { ApiError } from "@swastholink/api-client"
import { buildLoginRedirectUrl } from "@swastholink/auth"
import { Button } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import { useState } from "react"
import { siteConfig } from "@/config/site"
import { signOut } from "@/lib/api/sign-out"

export interface SignOutButtonProps {
  readonly className?: string
  readonly iconOnly?: boolean
}

export function SignOutButton({
  className,
  iconOnly = false,
}: SignOutButtonProps) {
  const [pending, setPending] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const LogOutIcon = icons["log-out"]

  async function handleSignOut() {
    setPending(true)
    setError(null)

    try {
      await signOut()
      window.location.assign(
        buildLoginRedirectUrl({ accountOrigin: siteConfig.accountUrl })
      )
    } catch (err) {
      if (err instanceof ApiError && err.status === 401) {
        window.location.assign(
          buildLoginRedirectUrl({ accountOrigin: siteConfig.accountUrl })
        )
        return
      }
      setError("Could not confirm sign-out. Please retry.")
      setPending(false)
    }
  }

  return (
    <div className="flex flex-col gap-1">
      <Button
        loading={pending}
        variant="destructive"
        size={iconOnly ? "icon-sm" : "sm"}
        className={className}
        onClick={handleSignOut}
        disabled={pending}
        aria-label={iconOnly ? "Sign out" : undefined}
      >
        <LogOutIcon className="size-4" aria-hidden="true" />
        {iconOnly ? null : (
          <span>{pending ? "Signing out..." : "Sign out"}</span>
        )}
      </Button>
      {error ? (
        <p role="alert" className="text-xs text-destructive">
          {error}
        </p>
      ) : null}
    </div>
  )
}
