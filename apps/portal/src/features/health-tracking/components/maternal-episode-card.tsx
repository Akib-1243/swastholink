import type { MaternalHealthEpisode } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import Link from "next/link"
import { routes } from "@/config/routes"
import {
  healthPlanDate,
  maternalStatusLabel,
} from "../utils/health-plans-display"

export function MaternalEpisodeCard({
  episode,
}: {
  readonly episode: MaternalHealthEpisode
}) {
  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">Maternal health episode</h2>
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
          className="text-sm font-medium underline underline-offset-4"
          href={routes.healthTracking.maternalEpisode(episode.id)}
        >
          View episode
        </Link>
      </CardHeader>
    </Card>
  )
}
