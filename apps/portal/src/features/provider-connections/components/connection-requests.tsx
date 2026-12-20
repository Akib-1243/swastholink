import { Avatar, AvatarFallback } from "@swastholink/ui/components/avatar"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import Link from "next/link"
import { formatDate } from "@/components/common/format"
import { LoadError } from "@/components/common/load-error"
import { routes } from "@/config/routes"
import { getConnections } from "../api/get-connections"
import { ConnectionActions } from "./connection-actions"

/** Requests still waiting for an answer, from providers and from the patient. */
export async function ConnectionRequests() {
  const outcome = await getConnections(1)
  if (outcome.status === "error")
    return <LoadError what="Your connection requests" />
  const waiting = outcome.value.data.filter((row) => row.status === "requested")
  const toAnswer = waiting.filter((row) => row.requestedBy === "provider")
  const sent = waiting.filter((row) => row.requestedBy === "patient")

  if (waiting.length === 0) {
    return (
      <Card>
        <EmptyState
          icon="inbox"
          title="No requests waiting"
          description="When a hospital or doctor asks to connect with you, the request appears here."
        />
      </Card>
    )
  }

  const row = (connection: (typeof waiting)[number], answer: boolean) => (
    <li key={connection.id}>
      <Card size="sm">
        <CardContent className="flex flex-wrap items-center gap-4">
          <Avatar className="size-10">
            <AvatarFallback>
              {(connection.provider.name ?? "?").charAt(0).toUpperCase()}
            </AvatarFallback>
          </Avatar>
          <div className="min-w-0 flex-1">
            <Link
              href={routes.providers.connection(connection.id)}
              className="font-medium hover:underline"
            >
              {connection.provider.name ?? "Provider"}
            </Link>
            <p className="text-sm text-muted-foreground">
              {connection.provider.kind === "professional"
                ? "Doctor"
                : "Hospital or clinic"}
              {" · "}Asked {formatDate(connection.requestedAt) ?? "recently"}
            </p>
          </div>
          {answer ? <ConnectionActions connection={connection} /> : null}
        </CardContent>
      </Card>
    </li>
  )

  return (
    <div className="space-y-8">
      {toAnswer.length > 0 ? (
        <section className="space-y-3">
          <h2 className="text-lg font-semibold">Waiting for your answer</h2>
          <ul className="space-y-3">{toAnswer.map((c) => row(c, true))}</ul>
        </section>
      ) : null}
      {sent.length > 0 ? (
        <section className="space-y-3">
          <h2 className="text-lg font-semibold">Sent by you</h2>
          <ul className="space-y-3">{sent.map((c) => row(c, false))}</ul>
        </section>
      ) : null}
    </div>
  )
}
