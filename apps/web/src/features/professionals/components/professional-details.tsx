import type { ProfessionCode } from "@swastholink/contracts"
import { Card, CardContent, CardHeader, CardTitle } from "@swastholink/ui/components/card"
import Link from "next/link"
import { notFound } from "next/navigation"
import { JsonLd } from "@/components/seo/json-ld"
import { routes, slugRoute } from "@/config/routes"
import {
  DirectoryDetails,
  isProfession,
  professionHeading,
  professionLabel,
} from "@/features/public-directory"
import { professionalData } from "@/lib/seo/structured-data"
import { getProfessional } from "../api/get-professionals"

/**
 * Today the API sends the name, profession and specialties. Bio, photo,
 * verified status, practice locations and offered packages follow once
 * Laravel publishes them.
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
      load={() => getProfessional(code, slug)}
      breadcrumb={[
        { label: "Professionals", href: routes.discovery.professionals },
        { label: professionHeading(code), href: listHref },
      ]}
      backHref={listHref}
      backLabel={`All ${professionHeading(code).toLowerCase()}`}
      render={(item) => ({
        crumb: item.name,
        body: (
          <>
            <JsonLd
              data={professionalData({
                name: item.name,
                path: slugRoute.profession(code, item.slug),
                specialties: item.specialties.map(({ name }) => name),
              })}
            />
            <Card>
              <CardHeader>
                <CardTitle>
                  <h2 className="text-base font-medium">Specialties</h2>
                </CardTitle>
              </CardHeader>
              <CardContent>
                {item.specialties.length === 0 ? (
                  <p className="text-sm text-muted-foreground">No specialties are listed yet.</p>
                ) : (
                  <ul className="flex flex-wrap gap-2">
                    {item.specialties.map((specialty) => (
                      <li key={specialty.slug}>
                        <Link
                          href={slugRoute.specialty(specialty.slug)}
                          className="inline-flex h-8 items-center rounded-lg border border-border px-3 text-sm hover:bg-muted focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none"
                        >
                          {specialty.name}
                        </Link>
                      </li>
                    ))}
                  </ul>
                )}
              </CardContent>
            </Card>
          </>
        ),
      })}
    />
  )
}
