import { ButtonLink } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { routes } from "@/config/routes"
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
          crumb: specialty.name,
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
                  <ul className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    {professionals.data.map((item) => (
                      <li key={item.id} className="min-w-0">
                        <ProfessionalCard professional={item} />
                      </li>
                    ))}
                  </ul>
                )}
              </section>
            </>
          ),
        }
      }}
    />
  )
}
