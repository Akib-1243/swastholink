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
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getMaternalEpisode } from "../api/get-maternal"
import {
  healthPlanDate,
  maternalStatusLabel,
} from "../utils/health-plans-display"

export async function MaternalEpisodeDetail({
  episodeId,
}: {
  readonly episodeId: string
}) {
  const outcome = await getMaternalEpisode(episodeId)

  if (outcome.status === "not_found") {
    return (
      <EmptyState
        icon="heart"
        title="Episode not found"
        description="This maternal health episode is not one of yours."
        action={
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.healthTracking.maternal}
          >
            Back to maternal health
          </Link>
        }
      />
    )
  }

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This episode could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.healthTracking.maternalEpisode(episodeId)}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const episode = outcome.result

  return (
    <Card className="border-border/70 bg-card/90 shadow-sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="text-xl font-semibold">Maternal health episode</h2>
          </CardTitle>
          <Badge variant="secondary">
            {maternalStatusLabel(episode.status)}
          </Badge>
        </div>
      </CardHeader>
      <CardContent>
        <dl className="grid gap-3 text-sm sm:grid-cols-2">
          <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
            <dt className="text-muted-foreground">Started</dt>
            <dd>{healthPlanDate(episode.startedOn)}</dd>
          </div>
          <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
            <dt className="text-muted-foreground">Last menstrual period</dt>
            <dd>{healthPlanDate(episode.lastMenstrualOn)}</dd>
          </div>
          <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
            <dt className="text-muted-foreground">Estimated due date</dt>
            <dd>{healthPlanDate(episode.estimatedDueOn)}</dd>
          </div>
          <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
            <dt className="text-muted-foreground">Ended</dt>
            <dd>{healthPlanDate(episode.endedOn)}</dd>
          </div>
          {episode.outcomeCode ? (
            <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-muted-foreground">Outcome</dt>
              <dd>{episode.outcomeCode.replaceAll("_", " ")}</dd>
            </div>
          ) : null}
        </dl>
      </CardContent>
    </Card>
  )
}
