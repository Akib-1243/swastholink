"use client"

import { Button } from "@swastholink/ui/components/button"
import { useState } from "react"
import { useSubmit } from "@/hooks/use-submit"

/** Runs one action. With `confirm`, a second press is needed. */
export function ActionButton({
  label,
  confirm,
  variant = "outline",
  action,
  onDone,
}: {
  label: string
  confirm?: string
  variant?: "default" | "outline" | "destructive"
  action: () => Promise<unknown>
  onDone: () => void
}) {
  const [asking, setAsking] = useState(false)
  const { pending, error, submit } = useSubmit(action, {
    fallback: "The action could not be completed.",
  })

  async function run() {
    if (confirm && !asking) return setAsking(true)
    if (await submit()) onDone()
    setAsking(false)
  }

  return (
    <span className="inline-flex flex-col items-start gap-1">
      <span className="inline-flex flex-wrap items-center gap-2">
        {asking ? (
          <span className="text-sm text-muted-foreground">{confirm}</span>
        ) : null}
        <Button
          size="sm"
          variant={variant}
          disabled={pending}
          onClick={() => void run()}
        >
          {asking ? `Yes, ${label.toLowerCase()}` : label}
        </Button>
        {asking && !pending ? (
          <Button size="sm" variant="outline" onClick={() => setAsking(false)}>
            Keep it
          </Button>
        ) : null}
      </span>
      {error ? (
        <span role="alert" className="text-xs text-destructive">
          {error}
        </span>
      ) : null}
    </span>
  )
}
