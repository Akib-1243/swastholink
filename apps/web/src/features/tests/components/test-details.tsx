import { Card, CardContent } from "@swastholink/ui/components/card"
import Link from "next/link"
import { itemMetadata } from "@/lib/seo/metadata"
import { JsonLd } from "@/components/seo/json-ld"
import { routes, slugRoute } from "@/config/routes"
import { DirectoryDetails, directoryHref } from "@/features/public-directory"
import { medicalTestData } from "@/lib/seo/structured-data"
import { getTest } from "../api/get-tests"

/**
 * Today the API sends the name and specimen type. Preparation notes, the
 * labs that offer the test and its price follow once Laravel publishes them.
 */
export function TestDetails({ slug }: { readonly slug: string }) {
  return (
    <DirectoryDetails
      load={() => getTest(slug)}
      breadcrumb={[{ label: "Tests", href: routes.discovery.tests }]}
      backHref={routes.discovery.tests}
      backLabel="All tests"
      render={(item) => ({
        title: item.name,
        description: item.specimenType ? `A diagnostic test on a ${item.specimenType.toLowerCase()} sample.` : "A diagnostic test.",
        body: (
          <>
            <JsonLd data={medicalTestData({ name: item.name, path: slugRoute.test(item.slug) })} />
            <Card>
              <CardContent>
                <dl className="grid gap-4 sm:grid-cols-2">
                  <div>
                    <dt className="text-sm text-muted-foreground">Specimen</dt>
                    <dd className="font-medium text-foreground">{item.specimenType ?? "Not available"}</dd>
                  </div>
                  <div>
                    <dt className="text-sm text-muted-foreground">Packages</dt>
                    <dd>
                      <Link
                        className="text-primary underline-offset-4 hover:underline"
                        href={directoryHref(routes.discovery.search, { q: item.name, category: "packages" })}
                      >
                        Find packages with this test
                      </Link>
                    </dd>
                  </div>
                </dl>
              </CardContent>
            </Card>
          </>
        ),
      })}
    />
  )
}

/** Title and description for the page, from the same read. */
export async function testMetadata(slug: string) {
  return itemMetadata(() => getTest(slug), slugRoute.test(slug), "A diagnostic test listed on SwasthoLink.")
}
