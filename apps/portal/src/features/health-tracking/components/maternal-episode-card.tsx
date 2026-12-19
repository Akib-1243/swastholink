import type { MaternalHealthEpisode } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import { buttonVariants } from "@swastholink/ui/components/button"
import Link from "next/link"
import { routes } from "@/config/routes"
import {
  healthPlanDate,
  maternalStatusLabel,
} from "../utils/health-plans-display"

const HeartIcon = icons.heart

export function MaternalEpisodeCard({
  episode,
}: {
  readonly episode: MaternalHealthEpisode
}) {
  return (
    <Card
      size="sm"
      className="border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none"
    >
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
          <HeartIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-3">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="break-words text-lg font-semibold leading-snug">
                Maternal health episode
              </h2>
            </CardTitle>
            <Badge variant="secondary">
              {maternalStatusLabel(episode.status)}
            </Badge>
          </div>
          <CardDescription>
            Started {healthPlanDate(episode.startedOn)}
            {episode.estimatedDueOn
              ? ` · Due ${healthPlanDate(episode.estimatedDueOn)}`
              : null}
          </CardDescription>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 w-full sm:min-h-8 sm:w-auto"
            )}
            href={routes.healthTracking.maternalEpisode(episode.id)}
          >
            View episode
          </Link>
        </div>
      </CardHeader>
    </Card>
  )
}
