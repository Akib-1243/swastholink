import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { getOverview } from "../api/get-overview"
import { HealthSectionCards } from "./health-section-cards"

export async function HealthOverviewContent() {
  let profile
  try {
    profile = await getOverview()
  } catch {
    return (
      <Alert variant="destructive">
        <AlertDescription>
          Your health overview could not be loaded.
        </AlertDescription>
      </Alert>
    )
  }

  if (!profile) {
    return (
      <EmptyState
        icon="file-text"
        title="No active patient profile"
        description="Your health overview will be available when you have an active patient profile."
      />
    )
  }
  return <HealthSectionCards sections={profile.sections} />
}
