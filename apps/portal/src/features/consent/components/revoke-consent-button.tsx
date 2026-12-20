"use client"

import { Button } from "@swastholink/ui/components/button"
import { useRouter } from "next/navigation"
import { useState } from "react"
import { useRevokeConsent } from "../hooks/use-revoke-consent"

export function RevokeConsentButton({
  consentId,
}: {
  readonly consentId: string
}) {
  const router = useRouter()
  const [pending, setPending] = useState(false)
  const [message, setMessage] = useState<string | null>(null)
  const revoke = useRevokeConsent()

  async function onClick() {
    setPending(true)
    setMessage(null)
    try {
      await revoke.mutateAsync(consentId)
      setMessage("This consent has been withdrawn.")
      router.refresh()
    } catch {
      setMessage(
        "This consent could not be withdrawn. Please try again in a moment."
      )
    } finally {
      setPending(false)
    }
  }

  return (
    <div className="space-y-2">
      <Button
        loading={pending}
        type="button"
        variant="outline"
        onClick={onClick}
        disabled={pending}
        className="min-h-11 sm:min-h-8"
      >
        {pending ? "Withdrawing..." : "Withdraw consent"}
      </Button>
      {message ? (
        <p role="status" className="text-sm text-muted-foreground">
          {message}
        </p>
      ) : null}
    </div>
  )
}
