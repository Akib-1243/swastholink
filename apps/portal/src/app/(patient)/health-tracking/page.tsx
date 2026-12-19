import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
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
          <Card className="h-full border-border/70 bg-card/90 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-md motion-reduce:transform-none motion-reduce:transition-none">
            <CardHeader className="flex-row items-start gap-4">
              <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                <icons.activity className="size-5" aria-hidden="true" />
              </span>
              <div className="min-w-0 space-y-2">
                <CardTitle>
                  <Link
                    className={cn(
                      "min-h-11 w-full justify-start px-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 sm:min-h-8",
                      buttonVariants({ variant: "link", size: "sm" })
                    )}
                    href={routes.healthTracking.monitoring}
                  >
                    Tracking plans and readings
                  </Link>
                </CardTitle>
                <CardDescription>
                  Review the monitoring plans and values you have recorded.
                </CardDescription>
              </div>
            </CardHeader>
          </Card>
        </li>
        <li>
          <Card className="h-full border-border/70 bg-card/90 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-md motion-reduce:transform-none motion-reduce:transition-none">
            <CardHeader className="flex-row items-start gap-4">
              <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                <icons.calendar className="size-5" aria-hidden="true" />
              </span>
              <div className="min-w-0 space-y-2">
                <CardTitle>
                  <Link
                    className={cn(
                      "rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2",
                      buttonVariants({ variant: "link", size: "sm" })
                    )}
                    href={routes.healthTracking.preventive}
                  >
                    Preventive health
                  </Link>
                </CardTitle>
                <CardDescription>
                  See vaccines and screenings your care team has recorded.
                </CardDescription>
              </div>
            </CardHeader>
          </Card>
        </li>
      </ul>
    </Container>
  )
}
