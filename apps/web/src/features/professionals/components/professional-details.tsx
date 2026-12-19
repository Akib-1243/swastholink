import type { ProfessionCode, PublicProfessional } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { CalendarClockIcon } from "lucide-react"
import Link from "next/link"
import { notFound } from "next/navigation"
import { itemMetadata } from "@/lib/seo/metadata"
import { JsonLd } from "@/components/seo/json-ld"
import { routes, slugRoute } from "@/config/routes"
import {
  DirectoryDetails,
  directoryHref,
  isProfession,
  professionHeading,
  professionLabel,
} from "@/features/public-directory"
import { professionalData } from "@/lib/seo/structured-data"
import { getProfessional, getProfessionals } from "../api/get-professionals"
import {
  bangladeshDay,
  formatFreeTime,
  groupFreeTimes,
} from "../utils/free-time"
import { portalBookingHref, ProfessionalCard } from "./professional-card"
import { SlotPicker } from "./slot-picker"

/**
 * A professional's public profile: who they are, their specialties, their
 * next free times and others in the same specialty. Booking itself happens
 * in the patient portal after sign-in. Bio, photo, fee and practice places
 * are not public data yet, so they are not shown.
 */
export async function ProfessionalDetails({
  profession,
  slug,
}: {
  readonly profession: string
  readonly slug: string
}) {
  if (!isProfession(profession)) notFound()
  const code: ProfessionCode = profession
  const listHref = slugRoute.professionDirectory(code)

  return (
    <DirectoryDetails
      load={async () => {
        const item = await getProfessional(code, slug)
        const first = item.specialties[0]
        const related = first
          ? await getProfessionals({
              specialty: first.slug,
              perPage: 4,
              sort: "name",
            })
              .then((page) =>
                page.data.filter((other) => other.id !== item.id).slice(0, 3)
              )
              .catch(() => [] as PublicProfessional[])
          : []
        return { item, related, firstSpecialty: first }
      }}
      breadcrumb={[
        { label: "Professionals", href: routes.discovery.professionals },
        { label: professionHeading(code), href: listHref },
      ]}
      backHref={listHref}
      backLabel={`All ${professionHeading(code).toLowerCase()}`}
      render={({ item, related, firstSpecialty }) => {
        const days = groupFreeTimes(item.availableTimes ?? [])
        const nextFreeTime = item.availableTimes?.[0]
        return {
          title: item.name,
          description: [
            professionLabel(item.professionCode),
            ...item.specialties.map(({ name }) => name),
          ].join(" · "),
          eyebrow: (
            <Badge variant="secondary">
              {professionLabel(item.professionCode)}
            </Badge>
          ),
          actions: nextFreeTime ? (
            <ButtonLink size="lg" href={portalBookingHref(item.id)}>
              Book a visit
            </ButtonLink>
          ) : null,
          body: (
            <>
              <JsonLd
                data={professionalData({
                  name: item.name,
                  path: slugRoute.profession(code, item.slug),
                  specialties: item.specialties.map(({ name }) => name),
                })}
              />
              <div className="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
                <Card>
                  <CardHeader>
                    <CardTitle>
                      <h2 className="flex items-center gap-2 text-base font-medium">
                        <CalendarClockIcon
                          aria-hidden="true"
                          className="size-4 text-muted-foreground"
                        />
                        Free times
                      </h2>
                    </CardTitle>
                    <CardDescription>
                      {nextFreeTime
                        ? `Next: ${formatFreeTime(nextFreeTime)}. Times are in Bangladesh time and may be taken at any moment.`
                        : "This professional has not published free times for the next two weeks."}
                    </CardDescription>
                  </CardHeader>
                  {days.length > 0 ? (
                    <CardContent className="space-y-4">
                      {days.map((day) => (
                        <div key={day.label} className="space-y-2">
                          <h3 className="text-sm font-medium text-foreground">
                            {day.label}
                          </h3>
                          <ul className="flex flex-wrap gap-2">
                            {day.times.map((slot) => (
                              <li key={slot.iso}>
                                <a
                                  href={portalBookingHref(
                                    item.id,
                                    bangladeshDay(slot.iso)
                                  )}
                                  className="inline-flex h-9 items-center rounded-full bg-muted/60 px-3.5 text-sm font-medium transition-colors hover:bg-primary hover:text-primary-foreground focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none"
                                >
                                  <time dateTime={slot.iso}>{slot.time}</time>
                                  <span className="sr-only">
                                    , book in the patient portal
                                  </span>
                                </a>
                              </li>
                            ))}
                          </ul>
                        </div>
                      ))}
                      <p className="text-xs text-muted-foreground">
                        Choosing a time opens the patient portal, where you sign
                        in and confirm it.
                      </p>
                    </CardContent>
                  ) : null}
                </Card>
                <Card className="h-fit">
                  <CardHeader>
                    <CardTitle>
                      <h2 className="text-base font-medium">Specialties</h2>
                    </CardTitle>
                  </CardHeader>
                  <CardContent>
                    {item.specialties.length === 0 ? (
                      <p className="text-sm text-muted-foreground">
                        No specialties are listed yet.
                      </p>
                    ) : (
                      <ul className="flex flex-wrap gap-2">
                        {item.specialties.map((specialty) => (
                          <li key={specialty.slug}>
                            <Link
                              href={slugRoute.specialty(specialty.slug)}
                              className="inline-flex h-8 items-center rounded-full bg-muted/60 px-3 text-sm transition-colors hover:bg-secondary hover:text-secondary-foreground focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none"
                            >
                              {specialty.name}
                            </Link>
                          </li>
                        ))}
                      </ul>
                    )}
                  </CardContent>
                </Card>
              </div>
              <section aria-labelledby="live-availability" className="space-y-4">
                <div className="space-y-1">
                  <h2
                    id="live-availability"
                    className="text-xl font-medium text-foreground"
                  >
                    Check open times
                  </h2>
                  <p className="text-sm text-muted-foreground">
                    Live from the booking schedule. Pick a day to see the times
                    that are still open.
                  </p>
                </div>
                <SlotPicker professionalId={item.id} />
              </section>
              {related.length > 0 && firstSpecialty ? (
                <section
                  aria-labelledby="related-professionals"
                  className="space-y-4"
                >
                  <div className="flex flex-wrap items-end justify-between gap-3">
                    <h2
                      id="related-professionals"
                      className="text-xl font-medium text-foreground"
                    >
                      Others in {firstSpecialty.name}
                    </h2>
                    <ButtonLink
                      variant="outline"
                      size="sm"
                      href={directoryHref(routes.discovery.professionals, {
                        specialty: firstSpecialty.slug,
                      })}
                    >
                      See all
                    </ButtonLink>
                  </div>
                  <MotionList as="ul" className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    {related.map((other) => (
                      <MotionItem key={other.id} as="li" className="h-full">
                        <ProfessionalCard professional={other} />
                      </MotionItem>
                    ))}
                  </MotionList>
                </section>
              ) : null}
            </>
          ),
        }
      }}
    />
  )
}

/** Title and description for the page, from the same read. */
export async function professionalMetadata(profession: string, slug: string) {
  if (!isProfession(profession)) return { title: "Not found" }
  return itemMetadata(
    () => getProfessional(profession, slug),
    slugRoute.profession(profession, slug),
    "A healthcare professional listed publicly on SwasthoLink."
  )
}
