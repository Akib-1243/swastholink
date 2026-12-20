"use client"

import { Button } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import { useRouter } from "next/navigation"
import { QueryScope } from "@/components/common/query-scope"
import { useJoinSession } from "../hooks/use-join-session"

function Join({ id }: { readonly id: string }) {
  const router = useRouter()
  const join = useJoinSession(id)
  if (join.isSuccess) {
    return (
      <p role="status" className="text-sm text-muted-foreground">
        You have joined. Stay on this page; your clinician will connect with
        you.
      </p>
    )
  }
  return (
    <div className="space-y-2">
      <Button
        size="lg"
        disabled={join.isPending}
        onClick={() =>
          join.mutate(undefined, { onSuccess: () => router.refresh() })
        }
      >
        <icons.video aria-hidden="true" />
        Join video visit
      </Button>
      {join.isError ? (
        <p role="alert" className="text-sm text-destructive">
          You could not join. The session may have ended or not started yet.
        </p>
      ) : null}
    </div>
  )
}

export function JoinSessionButton({ id }: { readonly id: string }) {
  return (
    <QueryScope>
      <Join id={id} />
    </QueryScope>
  )
}
