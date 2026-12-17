import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getHealthPassport } from "../api/get-health-passport"
import { GenerateHealthPassportButton } from "./generate-health-passport-button"
import { HealthPassportQueryProvider } from "./health-passport-query-provider"
import { HealthPassportSections } from "./health-passport-sections"

export async function HealthPassportView({
  patientId,
}: {
  readonly patientId: string | null
}) {
  if (patientId === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your health passport could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.health.passport}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const outcome = await getHealthPassport()

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your health passport could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.health.passport}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  if (outcome.status === "missing") {
    return (
      <Card>
        <CardContent className="space-y-4">
          <EmptyState
            icon="file-text"
            title="You have no health passport yet"
            description="A health passport is a summary of your records that you can share with a clinician. Make one to see it here."
          />
          <HealthPassportQueryProvider>
            <GenerateHealthPassportButton patientId={patientId} />
          </HealthPassportQueryProvider>
        </CardContent>
      </Card>
    )
  }

  return (
    <div className="space-y-6">
      <HealthPassportQueryProvider>
        <GenerateHealthPassportButton patientId={patientId} />
      </HealthPassportQueryProvider>
      <HealthPassportSections passport={outcome.result} />
    </div>
  )
}
