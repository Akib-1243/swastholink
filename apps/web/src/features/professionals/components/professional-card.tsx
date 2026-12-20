import type { PublicProfessional } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { siteConfig } from "@/config/site"
import { DirectoryCard, formatMoney, placeLabel, professionLabel, visitModeLabel } from "@/features/public-directory"
import { formatFreeTime, initialsOf } from "../utils/free-time"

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
  const fee = formatMoney(professional.feeFrom)
  const firstPlace = (professional.practices ?? []).find((practice) => practice.place)?.place
  const where = firstPlace ? [firstPlace.name, placeLabel(firstPlace)].filter(Boolean).join(", ") : null
  const modes = (professional.visitModes ?? []).map(visitModeLabel).filter((mode): mode is string => Boolean(mode))
  return (
    <DirectoryCard
      href={slugRoute.profession(
        professional.professionCode,
        professional.slug
      )}
      title={professional.name}
      icon="stethoscope"
      initials={initialsOf(professional.name) || undefined}
      imageUrl={professional.photoUrl}
      label={professionLabel(professional.professionCode)}
      verified={professional.verified}
      tags={professional.specialties.map(({ name }) => name)}
      meta={
        professional.nextAvailableAt ? (
          <span className="font-medium text-primary">Next free: {formatFreeTime(professional.nextAvailableAt)}</span>
        ) : (
          "No free times this fortnight"
        )
      }
      footer={
        fee || where || modes.length > 0 ? (
          <div className="space-y-1">
            {where ? <p className="line-clamp-1">{where}</p> : null}
            <p className="flex flex-wrap items-baseline justify-between gap-2">
              <span>{modes.join(" · ")}</span>
              {fee ? (
                <span className="text-base font-semibold text-foreground">
                  <span className="text-xs font-normal text-muted-foreground">from </span>
                  {fee}
                </span>
              ) : null}
            </p>
          </div>
        ) : null
      }
      action={
        professional.nextAvailableAt ? (
          <a
            href={portalBookingHref(professional.id)}
            className="inline-flex h-8 items-center rounded-full bg-primary px-3.5 text-sm font-medium text-primary-foreground transition hover:bg-primary/90 focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none"
          >
            Book<span className="sr-only"> {professional.name}</span>
          </a>
        ) : null
      }
      view={view}
    />
  )
}
