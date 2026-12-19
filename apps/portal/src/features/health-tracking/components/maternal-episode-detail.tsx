import type { ReactNode } from "react"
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
import { getMaternalEpisode } from "../api/get-maternal"
import {
  healthPlanDate,
  maternalStatusLabel,
} from "../utils/health-plans-display"

function Fact({
  label,
  children,
}: {
  readonly label: string
  readonly children: ReactNode
}) {
  return (
    <div className="min-w-0 space-y-1 rounded-xl border border-border bg-muted/30 p-4">
      <dt className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
        {label}
      </dt>
      <dd className="font-medium break-words">{children}</dd>
    </div>
  )
}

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
    <Card>
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="mt-0.5 flex size-12 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
          <icons.heart className="size-6" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-1.5">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="text-xl font-semibold">Maternal health episode</h2>
            </CardTitle>
            <Badge variant="secondary">
              {maternalStatusLabel(episode.status)}
            </Badge>
          </div>
          <CardDescription>
            Dates your care team recorded for this pregnancy.
          </CardDescription>
        </div>
      </CardHeader>
      <CardContent>
        <dl className="grid gap-3 text-sm sm:grid-cols-2">
          <Fact label="Started">{healthPlanDate(episode.startedOn)}</Fact>
          <Fact label="Last menstrual period">
            {healthPlanDate(episode.lastMenstrualOn)}
          </Fact>
          <Fact label="Estimated due date">
            {healthPlanDate(episode.estimatedDueOn)}
          </Fact>
          <Fact label="Ended">{healthPlanDate(episode.endedOn)}</Fact>
          {episode.outcomeCode ? (
            <Fact label="Outcome">
              {episode.outcomeCode.replaceAll("_", " ")}
            </Fact>
          ) : null}
        </dl>
      </CardContent>
    </Card>
  )
}
