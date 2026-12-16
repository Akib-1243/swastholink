import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getConsultations } from "../api/get-consultations"
import { ConsultationCard } from "./consultation-card"
import { ConsultationPagination } from "./consultation-pagination"

export async function ConsultationList({ page }: { readonly page: number }) {
  const result = await getConsultations(page).catch(() => null)

  if (result === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Consultations could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>
            Access may be restricted or the service may be unavailable.
          </p>
          <Link
            className={buttonVariants({ variant: "outline", size: "sm" })}
            href={routes.consultations.index}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  return (
    <div className="space-y-4">
      {result.data.length === 0 ? (
        <EmptyState
          icon="calendar"
          title="No consultations found"
          description="No consultations were found on this page."
        />
      ) : (
        <ul className="space-y-3">
          {result.data.map((item) => (
            <ConsultationCard key={item.id} consultation={item} />
          ))}
        </ul>
      )}
      <ConsultationPagination page={page} hasNext={result.hasNext} />
    </div>
  )
}
