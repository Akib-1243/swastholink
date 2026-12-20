import type { ConsentStatus } from "@swastholink/contracts"
import { buttonVariants } from "@swastholink/ui/components/button"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { consentStatusLabels } from "../utils/consent-display"

const FILTERS = [
  undefined,
  "requested",
  "active",
  "revoked",
  "expired",
] as const satisfies readonly (ConsentStatus | undefined)[]

function hrefFor(status?: ConsentStatus): string {
  return status
    ? `${routes.settings.consent}?status=${status}`
    : routes.settings.consent
}

export function ConsentFilters({
  activeStatus,
}: {
  readonly activeStatus?: ConsentStatus
}) {
  return (
    <nav aria-label="Filter consents by status" className="min-w-0">
      <ul className="flex flex-wrap gap-2">
        {FILTERS.map((status) => {
          const isActive = activeStatus === status
          return (
            <li key={status ?? "all"}>
              <Link
                href={hrefFor(status)}
                aria-current={isActive ? "page" : undefined}
                className={cn(
                  buttonVariants({
                    variant: isActive ? "default" : "outline",
                    size: "sm",
                  }),
                  "min-h-11 sm:min-h-8"
                )}
              >
                {status ? consentStatusLabels[status] : "All"}
              </Link>
            </li>
          )
        })}
      </ul>
    </nav>
  )
}
