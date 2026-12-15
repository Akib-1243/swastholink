import Link from "next/link"
import { routes } from "@/config/routes"
import type { ConsultationListItem } from "../schemas/consultation-list"

export function ConsultationCard({
  consultation,
}: {
  readonly consultation: ConsultationListItem
}) {
  return (
    <li className="rounded-lg border bg-card p-4 text-card-foreground">
      <p className="font-medium">{consultation.modality}</p>
      <p className="text-sm text-muted-foreground">
        Status: {consultation.status}
      </p>
      <Link
        className="mt-2 inline-block underline"
        href={routes.consultations.detail(consultation.id)}
      >
        View consultation details
      </Link>
    </li>
  )
}
