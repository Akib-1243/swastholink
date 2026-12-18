import type { PublicProfessional } from "@swastholink/contracts"
import { ButtonLink } from "@swastholink/ui/components/button"
import { slugRoute } from "@/config/routes"
import { siteConfig } from "@/config/site"
import { DirectoryCard, professionLabel } from "@/features/public-directory"
import { formatFreeTime, initialsOf } from "../utils/free-time"

/** Booking happens in the patient portal after sign-in. */
export const portalBookingUrl = `${siteConfig.portalUrl}/appointments/book`

export function ProfessionalCard({
  professional,
  view = "grid",
}: {
  readonly professional: PublicProfessional
  readonly view?: "grid" | "list"
}) {
  return (
    <DirectoryCard
      href={slugRoute.profession(professional.professionCode, professional.slug)}
      title={professional.name}
      icon="stethoscope"
      initials={initialsOf(professional.name) || undefined}
      label={professionLabel(professional.professionCode)}
      verified={professional.verified}
      meta={
        professional.nextAvailableAt
          ? `Next free time: ${formatFreeTime(professional.nextAvailableAt)}`
          : "No free times published yet"
      }
      tags={professional.specialties.map(({ name }) => name)}
      view={view}
      action={
        professional.nextAvailableAt ? (
          <ButtonLink size="sm" href={portalBookingUrl}>
            Book a visit
          </ButtonLink>
        ) : null
      }
    />
  )
}
