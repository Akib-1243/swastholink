"use client"

import type { PatientConnection } from "@swastholink/contracts"
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { Button, buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import Link from "next/link"
import { routes } from "@/config/routes"
import { usePatientConnections } from "../hooks/use-patient-connections"

const statusLabels: Record<PatientConnection["status"], string> = {
  requested: "Request pending",
  accepted: "Connected",
  rejected: "Declined",
  ended: "Ended",
}

function providerDirectory(connection: PatientConnection) {
  return connection.provider.kind === "professional"
    ? routes.healthcare.professionals
    : routes.healthcare.organizations
}

export function PatientConnections() {
  const connections = usePatientConnections()

  if (connections.isPending) {
    return <Skeleton className="h-40 w-full" />
  }

  if (connections.isError) {
    return (
      <Alert variant="destructive">
        <AlertTitle>Connections could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Check your access or try again.</p>
          <Button
            type="button"
            variant="outline"
            size="sm"
            onClick={() => void connections.refetch()}
          >
            Retry
          </Button>
        </AlertDescription>
      </Alert>
    )
  }

  if (connections.data.data.length === 0) {
    return (
      <EmptyState
        icon="users"
        title="No provider connections"
        description="Provider connections will appear here after you request or accept one."
        action={
          <Link
            className={buttonVariants({ variant: "outline", size: "sm" })}
            href={routes.providers.requests}
          >
            View connection requests
          </Link>
        }
      />
    )
  }

  return (
    <div className="space-y-4">
      <ul className="space-y-3">
        {connections.data.data.map((connection) => (
          <li key={connection.id}>
            <Card size="sm">
              <CardHeader>
                <div className="flex flex-wrap items-center gap-2">
                  <CardTitle>
                    <h2>
                      {connection.provider.name ?? "Provider name unavailable"}
                    </h2>
                  </CardTitle>
                  <Badge
                    variant={
                      connection.status === "accepted" ? "default" : "secondary"
                    }
                  >
                    {statusLabels[connection.status]}
                  </Badge>
                </div>
                <CardDescription className="capitalize">
                  {connection.provider.kind} · Requested by{" "}
                  {connection.requestedBy}
                </CardDescription>
                <nav
                  aria-label={`Actions for ${connection.provider.name ?? "provider"}`}
                  className="flex flex-wrap gap-4 text-sm"
                >
                  <Link
                    className="font-medium text-primary hover:underline"
                    href={providerDirectory(connection)}
                  >
                    Browse{" "}
                    {connection.provider.kind === "professional"
                      ? "professionals"
                      : "organizations"}
                  </Link>
                  <Link
                    className="font-medium text-primary hover:underline"
                    href={routes.providers.requests}
                  >
                    Connection requests
                  </Link>
                  {connection.status === "accepted" ? (
                    <Link
                      className="font-medium text-primary hover:underline"
                      href={routes.settings.consent}
                    >
                      Manage record consent
                    </Link>
                  ) : null}
                </nav>
              </CardHeader>
            </Card>
          </li>
        ))}
      </ul>
      <p className="text-sm text-muted-foreground">
        Showing {connections.data.data.length} of {connections.data.meta.total}{" "}
        connections.
      </p>
    </div>
  )
}
