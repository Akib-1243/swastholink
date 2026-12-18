import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { HealthSectionCards } from "@/features/health-overview"
import { getPassport } from "../api/get-passport"
import { GeneratePassportForm } from "./generate-passport-form"

const date = new Intl.DateTimeFormat("en-GB", {
  dateStyle: "medium", timeStyle: "short", timeZone: "Asia/Dhaka",
})

export async function HealthPassportContent() {
  const result = await getPassport().catch(() => null)

  if (result === null) {
    return (
      <Alert variant="destructive">
        <AlertDescription>Your passport could not be loaded.</AlertDescription>
      </Alert>
    )
  }

  if (!result) {
    return (
      <EmptyState
        icon="file-text"
        title="No active patient profile"
        description="Your health passport will be available when you have an active patient profile."
      />
    )
  }

  const { patientId, passport } = result

  return (
    <div className="space-y-4">
      {passport ? (
        <>
          <p className="text-sm text-muted-foreground">
            Generated {date.format(new Date(passport.generatedAt))}
          </p>
          {passport.outdated ? (
            <Alert>
              <AlertDescription>
                Your records have changed since this passport was generated.
              </AlertDescription>
            </Alert>
          ) : null}
          <HealthSectionCards sections={passport.sections} />
        </>
      ) : (
        <EmptyState
          icon="file-text"
          title="No health passport yet"
          description="Generate a passport from your available health records."
        />
      )}
      <GeneratePassportForm patientId={patientId} />
    </div>
  )
}
