import Link from "next/link"
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { HealthSectionName } from "@swastholink/contracts"
import { routes } from "@/config/routes"
import { getHealthOverview } from "../api/get-health-overview"

const cards = [
  { key: "allergies", label: "Allergies", href: routes.health.allergies },
  { key: "diagnoses", label: "Diagnoses", href: routes.health.diagnoses },
  { key: "reports", label: "Lab reports", href: routes.health.labReports },
  { key: "encounters", label: "Encounters" },
  { key: "observations", label: "Observations" },
] as const satisfies ReadonlyArray<{
  key: HealthSectionName
  label: string
  href?: string
}>

export async function HealthOverview() {
  const overview = await getHealthOverview().catch(() => null)
  if (!overview) {
    return (
      <Alert variant="destructive">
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
    <>
      <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        {cards.map((card) => {
          const summary = overview.sections[card.key]
          return (
            <Card key={card.key}>
              <CardHeader>
                <CardTitle>{card.label}</CardTitle>
              </CardHeader>
              <CardContent className="space-y-2">
                <p>
                  {summary.complete
                    ? `${summary.total} recorded`
                    : `${summary.total} visible - Access is limited`}
                </p>
                {"href" in card && (
                  <Link className="underline" href={card.href}>
                    View {card.label.toLowerCase()}
                  </Link>
                )}
              </CardContent>
            </Card>
          )
        })}
      </div>
      <Link className="inline-block underline" href={routes.health.records}>
        View medical records
      </Link>
    </>
  )
}
