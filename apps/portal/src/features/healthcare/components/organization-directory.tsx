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
import { getDirectory } from "../api/get-directory"

export async function OrganizationDirectory({
  q,
}: {
  readonly q?: string
}) {
  const outcome = await getDirectory({ q, page: 1 })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Organizations could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>The service may be unavailable. Please try again.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.healthcare.organizations}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { organizations } = outcome

  if (organizations.data.length === 0) {
    return (
      <EmptyState
        icon="building"
        title="No organizations found"
        description="No organization matches that search. Try a different name."
      />
    )
  }

  return (
    <ul className="space-y-3">
      {organizations.data.map((organization) => (
        <li key={organization.id}>
          <Card
            size="sm"
            className="border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none"
          >
            <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
              <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                <icons.building className="size-5" aria-hidden="true" />
              </span>
              <div className="min-w-0 space-y-2">
                <CardTitle>
                  <h2 className="break-words text-lg font-semibold leading-snug">
                    {organization.name}
                  </h2>
                </CardTitle>
                <CardDescription className="break-words">
                  {organization.facilities.length > 0
                    ? organization.facilities
                        .map(
                          (facility) =>
                            facility.city ??
                            facility.district ??
                            facility.name
                        )
                        .filter(Boolean)
                        .join(", ")
                    : "No facility locations published."}
                </CardDescription>
              </div>
            </CardHeader>
          </Card>
        </li>
      ))}
    </ul>
  )
}
