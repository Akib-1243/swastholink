import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health Tracking" }

export default async function HealthTrackingPage() {
  await requireAuth(routes.healthTracking.index)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Health Tracking"
        description="Keep track of the values you monitor, and the plans you follow."
      />

      <ul className="grid gap-4 sm:grid-cols-2">
        <li>
          <Link
            className={cn(
              buttonVariants({ variant: "outline" }),
              "min-h-11 w-full justify-start sm:min-h-8"
            )}
            href={routes.healthTracking.monitoring}
          >
            <icons.activity aria-hidden="true" />
            <span>Tracking plans and readings</span>
          </Link>
        </li>
        <li>
          <Link
            className={cn(
              buttonVariants({ variant: "outline" }),
              "min-h-11 w-full justify-start sm:min-h-8"
            )}
            href={routes.healthTracking.preventive}
          >
            <icons.calendar aria-hidden="true" />
            <span>Preventive health</span>
          </Link>
        </li>
      </ul>
    </Container>
  )
}
