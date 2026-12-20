"use client"

import { Button } from "@swastholink/ui/components/button"
import { useRouter } from "next/navigation"
import { useState } from "react"
import { useDeclinePreventivePlan } from "../hooks/use-decline-preventive-plan"

export function DeclinePreventivePlanButton({
  planId,
  version,
}: {
  readonly planId: string
  readonly version: number
}) {
  const router = useRouter()
  const [pending, setPending] = useState(false)
  const [message, setMessage] = useState<string | null>(null)
  const decline = useDeclinePreventivePlan()

  async function onClick() {
    setPending(true)
    setMessage(null)
    try {
      await decline.mutateAsync({ id: planId, version })
      setMessage("You have declined this preventive item.")
      router.refresh()
    } catch {
      setMessage(
        "This item could not be declined. Please try again in a moment."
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
        {pending ? "Declining..." : "Decline"}
      </Button>
      {message ? (
        <p role="status" className="text-sm text-muted-foreground">
          {message}
        </p>
      ) : null}
    </div>
  )
}
