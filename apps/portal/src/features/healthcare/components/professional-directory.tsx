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
import { professionLabels } from "../utils/discovery-display"

export async function ProfessionalDirectory({
  q,
  page,
}: {
  readonly q?: string
  readonly page: number
}) {
  const outcome = await getDirectory({ q, page })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>The directory could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>The service may be unavailable. Please try again.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.healthcare.professionals}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { professionals } = outcome

  if (professionals.data.length === 0) {
    return (
      <EmptyState
        icon="users"
        title="No professionals found"
        description={
          q
            ? "No professional matches that search. Try a different name."
            : "No professionals are published yet."
        }
      />
    )
  }

  return (
    <div className="space-y-4">
      <ul className="space-y-3">
        {professionals.data.map((professional) => (
          <li key={professional.id}>
            <Card
              size="sm"
              className="border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none"
            >
              <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
                <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                  <icons.users className="size-5" aria-hidden="true" />
                </span>
                <div className="min-w-0 space-y-2">
                  <CardTitle>
                    <h2 className="break-words text-lg font-semibold leading-snug">
                      {professional.name}
                    </h2>
                  </CardTitle>
                  <CardDescription className="break-words">
                    {professionLabels[professional.professionCode]}
                    {professional.specialties.length > 0
                      ? ` · ${professional.specialties
                          .map((specialty) => specialty.name)
                          .join(", ")}`
                      : ""}
                  </CardDescription>
                </div>
              </CardHeader>
            </Card>
          </li>
        ))}
      </ul>

      <p className="text-sm text-muted-foreground">
        Showing {professionals.data.length} of {professionals.meta.total}{" "}
        {professionals.meta.total === 1 ? "professional" : "professionals"}
      </p>
    </div>
  )
}
