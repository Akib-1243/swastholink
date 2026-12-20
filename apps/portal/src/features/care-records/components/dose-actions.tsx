"use client"

import { Button } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import { useRouter } from "next/navigation"
import { QueryScope } from "@/components/common/query-scope"
import { useChangeDose } from "../hooks/use-change-dose"

function Actions({
  id,
  version,
  name,
}: {
  readonly id: string
  readonly version: number
  readonly name: string
}) {
  const router = useRouter()
  const change = useChangeDose(id, version)
  const done = () => router.refresh()
  return (
    <span className="flex flex-col items-end gap-1">
      <span className="flex gap-1">
        <Button
          size="sm"
          disabled={change.isPending}
          onClick={() => change.mutate("take", { onSuccess: done })}
          aria-label={`Mark ${name} as taken`}
        >
          <icons.check aria-hidden="true" />
          Taken
        </Button>
        <Button
          size="sm"
          variant="ghost"
          disabled={change.isPending}
          onClick={() => change.mutate("skip", { onSuccess: done })}
          aria-label={`Skip ${name}`}
        >
          Skip
        </Button>
      </span>
      {change.isError ? (
        <span role="alert" className="text-xs text-destructive">
          Not saved. Try again.
        </span>
      ) : null}
    </span>
  )
}

/** Taken and Skip for a dose that is still due. The server checks it is the patient's own. */
export function DoseActions(props: {
  readonly id: string
  readonly version: number
  readonly name: string
}) {
  return (
    <QueryScope>
      <Actions {...props} />
    </QueryScope>
  )
}
