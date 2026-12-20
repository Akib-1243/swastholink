import Link from "next/link"
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { buttonVariants } from "@swastholink/ui/components/button"
import type { HealthSectionName } from "@swastholink/contracts"
import { icons, type IconName } from "@swastholink/ui/icons"
import { routes } from "@/config/routes"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { cn } from "@swastholink/ui/lib/utils"
import { getHealthOverview } from "../api/get-health-overview"

const ArrowUpRight = icons["arrow-up-right"]

const cards = [
  {
    key: "allergies",
    label: "Allergies",
    href: routes.health.allergies,
    icon: "health",
  },
  {
    key: "diagnoses",
    label: "Diagnoses",
    href: routes.health.diagnoses,
    icon: "clipboard-check",
  },
  {
    key: "reports",
    label: "Lab reports",
    href: routes.health.labReports,
    icon: "test-tube",
  },
  { key: "encounters", label: "Encounters", icon: "calendar" },
  { key: "observations", label: "Observations", icon: "activity" },
] as const satisfies ReadonlyArray<{
  key: HealthSectionName
  label: string
  href?: string
  icon: IconName
}>

export async function HealthOverview() {
  const overview = await getHealthOverview().catch(() => null)
  if (!overview) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your health overview could not be loaded</AlertTitle>
        <AlertDescription>
          <Link className="underline" href={routes.health.overview}>
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  return (
    <section aria-labelledby="health-summary-heading" className="space-y-5">
      <div className="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div className="space-y-1">
          <h2
            id="health-summary-heading"
            className="text-lg font-semibold tracking-tight"
          >
            Health at a glance
          </h2>
          <p className="text-sm text-muted-foreground">
            A summary of records visible to your account.
          </p>
        </div>
        <Link
          className={cn(
            buttonVariants({ variant: "outline" }),
            "min-h-11 w-full sm:w-auto"
          )}
          href={routes.health.records}
        >
          View medical records
          <ArrowUpRight aria-hidden="true" />
        </Link>
      </div>
      <MotionList as="div" className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        {cards.map((card) => {
          const summary = overview.sections[card.key]
          const Icon = icons[card.icon]
          return (
            <MotionItem key={card.key} as="div" className="h-full">
              <Card className="h-full rounded-3xl transition ui-feedback duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/10 motion-reduce:transition-none">
                <CardHeader className="flex-row items-start justify-between gap-4">
                  <div className="min-w-0 space-y-1">
                    <CardTitle>
                      <h3 className="text-base font-semibold">{card.label}</h3>
                    </CardTitle>
                    <CardDescription>
                      {summary.complete ? "Records on file" : "Visible records"}
                    </CardDescription>
                  </div>
                  <span className="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-primary/20 to-primary/5 text-primary">
                    <Icon className="size-5" aria-hidden="true" />
                  </span>
                </CardHeader>
                <CardContent className="mt-auto space-y-3">
                  <p className="text-3xl font-semibold tracking-tight tabular-nums">
                    {summary.total}
                    <span className="sr-only">
                      {summary.total === 1 ? " record" : " records"}
                    </span>
                  </p>
                  {!summary.complete && (
                    <p className="text-sm font-medium text-warning">
                      Access is limited
                    </p>
                  )}
                  {"href" in card && (
                    <Link
                      className={cn(
                        buttonVariants({ variant: "ghost", size: "sm" }),
                        "-ml-2 min-h-11"
                      )}
                      href={card.href}
                    >
                      View {card.label.toLowerCase()}
                      <icons.arrow aria-hidden="true" />
                    </Link>
                  )}
                </CardContent>
              </Card>
            </MotionItem>
          )
        })}
      </MotionList>
    </section>
  )
}
