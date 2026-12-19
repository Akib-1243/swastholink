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
import { getEmergencyContacts } from "../api/get-emergency-contacts"

export async function EmergencyContactList({
  page,
}: {
  readonly page: number
}) {
  const outcome = await getEmergencyContacts({ page })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your emergency contacts could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.emergency.index}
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
        icon="emergency"
        title="No emergency contacts yet"
        description="Add someone a clinician may call if they cannot reach you."
        action={
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.family.add}
          >
            Add a family member
          </Link>
        }
      />
    )
  }

  return (
    <ul className="space-y-3">
      {data.map((contact) => (
        <li key={contact.id}>
          <Card>
            <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
              <span className="flex size-11 shrink-0 items-center justify-center rounded-full bg-destructive/10 text-destructive">
                <icons.emergency className="size-5" aria-hidden="true" />
              </span>
              <div className="min-w-0 space-y-1.5">
                <CardTitle>
                  <h2 className="text-base leading-snug font-semibold break-words">
                    {contact.displayName}
                  </h2>
                </CardTitle>
                <CardDescription className="break-words">
                  {[
                    contact.relationshipLabel,
                    contact.phone,
                    contact.email,
                  ]
                    .filter(Boolean)
                    .join(" · ") || "No contact details saved."}
                </CardDescription>
                {contact.isEmergencyPrimary ? (
                  <p className="inline-flex rounded-full bg-primary/10 px-3 py-1 text-sm font-medium text-primary">
                    First person to contact.
                  </p>
                ) : null}
              </div>
            </CardHeader>
          </Card>
        </li>
      ))}
    </ul>
  )
}
