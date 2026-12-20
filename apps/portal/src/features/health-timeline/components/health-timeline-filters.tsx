import {
  clinicalRecordKinds,
  type ClinicalRecordKind,
} from "@swastholink/contracts"
import { buttonVariants } from "@swastholink/ui/components/button"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import {
  buildTimelineHref,
  timelineKindLabels,
} from "../utils/timeline-display"

export function HealthTimelineFilters({
  activeKind,
}: {
  readonly activeKind?: ClinicalRecordKind
}) {
  return (
    <nav aria-label="Filter the timeline by kind" className="min-w-0">
      <ul className="flex flex-wrap gap-2">
        <li>
          <Link
            href={buildTimelineHref({})}
            aria-current={activeKind === undefined ? "page" : undefined}
            className={cn(
              buttonVariants({
                variant: activeKind === undefined ? "default" : "outline",
                size: "sm",
              }),
              "min-h-11 sm:min-h-8"
            )}
          >
            Everything
          </Link>
        </li>
        {clinicalRecordKinds.map((kind) => {
          const isActive = activeKind === kind
          return (
            <li key={kind}>
              <Link
                href={buildTimelineHref({ recordKind: kind })}
                aria-current={isActive ? "page" : undefined}
                className={cn(
                  buttonVariants({
                    variant: isActive ? "default" : "outline",
                    size: "sm",
                  }),
                  "min-h-11 sm:min-h-8"
                )}
              >
                {timelineKindLabels[kind]}
              </Link>
            </li>
          )
        })}
      </ul>
    </nav>
  )
}
