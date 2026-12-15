import Link from "next/link"
import { routes } from "@/config/routes"
import { listConsultations } from "../api/list-consultations"
import { ConsultationCard } from "./consultation-card"
import { ConsultationPagination } from "./consultation-pagination"

export async function ConsultationList({ page }: { readonly page: number }) {
  const result = await listConsultations(page).catch(() => null)

  if (result === null)
    return (
      <p role="alert" className="rounded-lg border p-4">
        Consultations could not be loaded. Access may be restricted or the
        service may be unavailable.{" "}
        <Link className="underline" href={routes.consultations.index}>
          Try again
        </Link>
        .
      </p>
    )

  return (
    <>
      {result.data.length === 0 ? (
        <p className="rounded-lg border p-4">
          No consultations found on this page.
        </p>
      ) : (
        <ul className="space-y-3">
          {result.data.map((item) => (
            <ConsultationCard key={item.id} consultation={item} />
          ))}
        </ul>
      )}
      <ConsultationPagination page={page} hasNext={result.hasNext} />
    </>
  )
}
