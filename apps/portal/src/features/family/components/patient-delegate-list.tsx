import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getPatientDelegates } from "../api/get-patient-delegates"

function accessEnd(value: string | null): string {
  if (!value) {
    return "No end date"
  }
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "No end date"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeZone: "Asia/Dhaka",
  }).format(date)
}

export async function PatientDelegateList({
  page,
}: {
  readonly page: number
}) {
  const outcome = await getPatientDelegates({ page })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your access list could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.family.access}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { data } = outcome.result

  if (data.length === 0) {
    return (
      <EmptyState
        icon="key"
        title="Nobody may act for you"
        description="Name a family member to let them manage your health information on your behalf."
      />
    )
  }

  return (
    <ul className="space-y-3">
      {data.map((delegate) => (
        <li key={delegate.id}>
          <Card
            size="sm"
            className="border-border/70 bg-card/90 shadow-sm"
          >
            <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
              <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                <icons.key className="size-5" aria-hidden="true" />
              </span>
              <div className="min-w-0 space-y-2">
                <CardTitle>
                  <h2 className="break-words text-lg font-semibold leading-snug">
                    {delegate.familyMemberName ?? "Family member"}
                  </h2>
                </CardTitle>
                <CardDescription>
                  {delegate.relationshipType} · until{" "}
                  {accessEnd(delegate.validUntil)}
                </CardDescription>
              </div>
            </CardHeader>
          </Card>
        </li>
      ))}
    </ul>
  )
}
