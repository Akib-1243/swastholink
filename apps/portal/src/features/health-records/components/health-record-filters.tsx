import {
  clinicalRecordKinds,
  type ClinicalRecordKind,
} from "@swastholink/contracts"
import { buttonVariants } from "@swastholink/ui/components/button"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import {
  buildHealthRecordsHref,
  recordKindLabels,
} from "../utils/record-display"

export function HealthRecordFilters({
  activeKind,
}: {
  readonly activeKind?: ClinicalRecordKind
}) {
  return (
    <nav aria-label="Filter records by kind" className="min-w-0">
      <ul className="flex flex-wrap gap-2">
        <li>
          <Link
            href={buildHealthRecordsHref({})}
            aria-current={activeKind === undefined ? "page" : undefined}
            className={cn(
              buttonVariants({
                variant: activeKind === undefined ? "default" : "outline",
                size: "sm",
              }),
              "min-h-11 sm:min-h-8"
            )}
          >
            All records
          </Link>
        </li>
        {clinicalRecordKinds.map((kind) => {
          const isActive = activeKind === kind
          return (
            <li key={kind}>
              <Link
                href={buildHealthRecordsHref({ recordKind: kind })}
                aria-current={isActive ? "page" : undefined}
                className={cn(
                  buttonVariants({
                    variant: isActive ? "default" : "outline",
                    size: "sm",
                  }),
                  "min-h-11 sm:min-h-8"
                )}
              >
                {recordKindLabels[kind]}
              </Link>
            </li>
          )
        })}
      </ul>
    </nav>
  )
}
