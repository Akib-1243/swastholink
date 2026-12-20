import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { ButtonLink } from "@swastholink/ui/components/button"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { StatCard } from "@swastholink/ui/components/stat-card"
import { routes } from "@/config/routes"
import type { getVerificationSummary } from "@/lib/server/verification-summary"

type Summary = Awaited<ReturnType<typeof getVerificationSummary>>

export function DashboardSummary({ summary }: { readonly summary: Summary }) {
  if (summary.status === "error") {
    return (
      <Alert variant="destructive">
        <AlertTitle>Dashboard data could not be loaded</AlertTitle>
        <AlertDescription>{summary.message}</AlertDescription>
      </Alert>
    )
  }

  return (
    <section aria-label="Verification queue counts" className="space-y-4">
      <MotionList as="div" className="grid gap-4 md:grid-cols-2">
        <MotionItem as="div" className="h-full">
          <StatCard
            className="h-full"
            icon="stethoscope"
            label="Professional reviews pending"
            value={summary.pendingProfessionals}
            note="Open professional queue"
          />
        </MotionItem>
        <MotionItem as="div" className="h-full">
          <StatCard
            className="h-full"
            icon="building"
            label="Organization reviews pending"
            value={summary.pendingOrganizations}
            note="Open organisation queue"
          />
        </MotionItem>
      </MotionList>
      <div className="flex flex-wrap gap-2">
        <ButtonLink
          variant="outline"
          size="sm"
          className="rounded-full"
          href={routes.professionals.pending}
        >
          Open professional queue
        </ButtonLink>
        <ButtonLink
          variant="outline"
          size="sm"
          className="rounded-full"
          href={routes.organizations.pending}
        >
          Open organization queue
        </ButtonLink>
      </div>
      <p className="text-sm text-muted-foreground">
        Counts reflect submitted verification requests visible through the
        verification API, not total platform accounts.
      </p>
    </section>
  )
}
