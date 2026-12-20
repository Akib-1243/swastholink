"use client"

import { Button } from "@swastholink/ui/components/button"
import { useRouter } from "next/navigation"
import { useState } from "react"
import { useRevokeShare } from "../hooks/use-revoke-share"

export function RevokeShareButton({ shareId }: { readonly shareId: string }) {
  const router = useRouter()
  const [pending, setPending] = useState(false)
  const [message, setMessage] = useState<string | null>(null)
  const revoke = useRevokeShare()

  async function onClick() {
    setPending(true)
    setMessage(null)
    try {
      await revoke.mutateAsync(shareId)
      setMessage("This share has been withdrawn.")
      router.refresh()
    } catch {
      setMessage("This share could not be withdrawn. Please try again.")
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
        {pending ? "Withdrawing..." : "Withdraw share"}
      </Button>
      {message ? (
        <p role="status" className="text-sm text-muted-foreground">
          {message}
        </p>
      ) : null}
    </div>
  )
}
