import type { PublicProfessional } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { siteConfig } from "@/config/site"
import { DirectoryCard, professionLabel } from "@/features/public-directory"
import { initialsOf } from "../utils/free-time"

/** Booking happens in the patient portal after sign-in. */
export const portalBookingUrl = `${siteConfig.portalUrl}/appointments/book`

/** The portal booking page for one professional, opened on the day of a chosen time when given. */
export function portalBookingHref(
  professionalId: string,
  day?: string
): string {
  const query = new URLSearchParams({ professionalId })
  if (day) {
    query.set("day", day)
  }
  return `${portalBookingUrl}?${query.toString()}`
}

export function ProfessionalCard({
  professional,
  view = "grid",
}: {
  readonly professional: PublicProfessional
  readonly view?: "grid" | "list"
}) {
  return (
    <DirectoryCard
      href={slugRoute.profession(
        professional.professionCode,
        professional.slug
      )}
      title={professional.name}
      icon="stethoscope"
      initials={initialsOf(professional.name) || undefined}
      label={professionLabel(professional.professionCode)}
      tags={professional.specialties.map(({ name }) => name)}
      view={view}
    />
  )
}
