import { Alert, AlertDescription, AlertTitle } from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent, CardHeader, CardTitle } from "@swastholink/ui/components/card"
import Link from "next/link"
import { routes } from "@/config/routes"
import type { getVerificationSummary } from "../api/get-verification-summary"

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
    <section aria-label="Verification queue counts" className="grid gap-4 md:grid-cols-2">
      <Card>
        <CardHeader>
          <CardTitle>Professional reviews pending</CardTitle>
        </CardHeader>
        <CardContent className="space-y-3">
          <p className="text-3xl font-semibold">{summary.pendingProfessionals}</p>
          <Link className={buttonVariants({ variant: "outline", size: "sm" })} href={routes.professionals.pending}>
            Open professional queue
          </Link>
        </CardContent>
      </Card>
      <Card>
        <CardHeader>
          <CardTitle>Organization reviews pending</CardTitle>
        </CardHeader>
        <CardContent className="space-y-3">
          <p className="text-3xl font-semibold">{summary.pendingOrganizations}</p>
          <Link className={buttonVariants({ variant: "outline", size: "sm" })} href={routes.organizations.pending}>
            Open organization queue
          </Link>
        </CardContent>
      </Card>
      <p className="text-sm text-muted-foreground md:col-span-2">
        Counts reflect submitted verification requests visible through the
        verification API, not total platform accounts.
      </p>
    </section>
  )
}
