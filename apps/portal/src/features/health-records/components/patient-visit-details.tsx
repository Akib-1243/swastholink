import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getPatientVisit } from "../api/get-patient-visit"
import { formatRecordTimestamp } from "../utils/record-display"

export async function PatientVisitDetails({
  encounterId,
}: {
  readonly encounterId: string
}) {
  const outcome = await getPatientVisit(encounterId)

  if (outcome.status === "not_found") {
    return (
      <EmptyState
        icon="file-text"
        title="Visit not found"
        description="This visit could not be found in your own health records."
        action={
          <Link
            href={routes.health.records}
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
          >
            Back to records
          </Link>
        }
      />
    )
  }

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This visit could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.health.visit(encounterId)}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { encounter, notes } = outcome
  const statusLabel =
    encounter.status === "completed" ? "Completed" : "In progress"

  return (
    <div className="space-y-6">
      <Card>
        <CardHeader>
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2>Visit</h2>
            </CardTitle>
            <Badge variant="outline">{statusLabel}</Badge>
          </div>
          <CardDescription>
            {formatRecordTimestamp(encounter.record.eventAt)} ·{" "}
            {encounter.record.workspace.name ?? "Care team"}
          </CardDescription>
        </CardHeader>
        <CardContent className="space-y-4">
          {notes.length === 0 ? (
            <p className="text-sm text-muted-foreground">
              No visit note has been added.
            </p>
          ) : (
            notes.map((note) => (
              <article
                key={note.id}
                className="space-y-2 rounded-lg border border-border p-4"
              >
                <h3 className="font-medium">Visit note</h3>
                <p className="text-sm break-words whitespace-pre-wrap">
                  {note.body}
                </p>
              </article>
            ))
          )}
        </CardContent>
      </Card>
    </div>
  )
}
