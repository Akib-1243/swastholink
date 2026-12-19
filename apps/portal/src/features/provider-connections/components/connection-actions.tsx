"use client"

import type { PatientConnection } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { useRouter } from "next/navigation"
import { ConfirmAction } from "@/components/common/confirm-action"
import { QueryScope } from "@/components/common/query-scope"
import { useChangeConnection } from "../hooks/use-change-connection"

function Actions({ connection }: { readonly connection: PatientConnection }) {
  const router = useRouter()
  const change = useChangeConnection(connection.id)
  const after = { onSuccess: () => router.refresh() }

  if (change.isError) {
    return (
      <p role="alert" className="text-sm text-destructive">
        That did not work. The request may already have been answered.
      </p>
    )
  }

  const waitingForPatient =
    connection.status === "requested" && connection.requestedBy === "provider"

  return (
    <div className="flex flex-wrap gap-2">
      {waitingForPatient ? (
        <>
          <Button
            disabled={change.isPending}
            onClick={() => change.mutate("accept", after)}
          >
            Accept
          </Button>
          <Button
            variant="outline"
            disabled={change.isPending}
            onClick={() => change.mutate("reject", after)}
          >
            Decline
          </Button>
        </>
      ) : null}
      {connection.status === "accepted" ? (
        <ConfirmAction
          label="Disconnect"
          title="Disconnect this provider?"
          description="They will no longer be linked to you. Record consent you gave is managed separately in Privacy & Consent."
          variant="destructive"
          pending={change.isPending}
          onConfirm={(done) =>
            change.mutate("disconnect", {
              onSuccess: () => {
                done()
                router.refresh()
              },
            })
          }
        />
      ) : null}
    </div>
  )
}

/** Accept, decline or end a connection, whichever applies now. */
export function ConnectionActions({
  connection,
}: {
  readonly connection: PatientConnection
}) {
  return (
    <QueryScope>
      <Actions connection={connection} />
    </QueryScope>
  )
}
