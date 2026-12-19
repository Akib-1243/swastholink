import { ButtonLink } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { routes, slugRoute } from "@/config/routes"
import { itemMetadata } from "@/lib/seo/metadata"
import { ProfessionalCard } from "@/features/professionals"
import { DirectoryDetails, directoryHref } from "@/features/public-directory"
import { getSpecialty } from "../api/get-specialties"

export function SpecialtyDetails({ slug }: { readonly slug: string }) {
  return (
    <DirectoryDetails
      load={() => getSpecialty(slug)}
      breadcrumb={[{ label: "Specialties", href: routes.discovery.specialties }]}
      backHref={routes.discovery.specialties}
      backLabel="All specialties"
      render={({ specialty, professionals }) => {
        const allHref = directoryHref(routes.discovery.professionals, { specialty: specialty.slug })
        return {
          title: specialty.name,
          description: `Verified professionals who practise ${specialty.name.toLowerCase()} on SwasthoLink.`,
          body: (
            <>
              <section aria-labelledby="specialty-professionals" className="space-y-4">
                <div className="flex flex-wrap items-end justify-between gap-3">
                  <h2 id="specialty-professionals" className="text-xl font-medium text-foreground">
                    Professionals in this specialty
                  </h2>
                  {professionals && professionals.meta.total > professionals.data.length ? (
                    <ButtonLink variant="outline" size="sm" href={allHref}>
                      See all {professionals.meta.total}
                    </ButtonLink>
                  ) : null}
                </div>
                {professionals === null ? (
                  <p className="text-sm text-muted-foreground">The professionals list could not be loaded right now.</p>
                ) : professionals.data.length === 0 ? (
                  <EmptyState
                    icon="stethoscope"
                    title="No professionals listed yet"
                    description="Professionals who practise this specialty will appear here."
                  />
                ) : (
                  <MotionList as="ul" className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    {professionals.data.map((item) => (
                      <MotionItem key={item.id} as="li" className="h-full">
                        <ProfessionalCard professional={item} />
                      </MotionItem>
                    ))}
                  </MotionList>
                )}
              </section>
            </>
          ),
        }
      }}
    />
  )
}

/** Title and description for the page, from the same read. */
export async function specialtyMetadata(slug: string) {
  return itemMetadata(async () => (await getSpecialty(slug)).specialty, slugRoute.specialty(slug), "Verified professionals in this specialty on SwasthoLink.")
}
