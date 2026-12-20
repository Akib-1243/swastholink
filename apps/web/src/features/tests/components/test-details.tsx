import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
import { itemMetadata } from "@/lib/seo/metadata"
import { JsonLd } from "@/components/seo/json-ld"
import { siteConfig } from "@/config/site"
import { routes, slugRoute } from "@/config/routes"
import {
  DirectoryDetails,
  directoryHref,
  formatMoney,
  OfferingList,
  placeLabel,
  providerHref,
  turnaroundLabel,
} from "@/features/public-directory"
import { medicalTestData } from "@/lib/seo/structured-data"
import { getTest } from "../api/get-tests"

/** A test: how to prepare, how soon results come, and the labs that offer it, cheapest first. */
export function TestDetails({ slug }: { readonly slug: string }) {
  return (
    <DirectoryDetails
      load={() => getTest(slug)}
      breadcrumb={[{ label: "Tests", href: routes.discovery.tests }]}
      backHref={routes.discovery.tests}
      backLabel="All tests"
      render={(item) => {
        const price = formatMoney(item.priceFrom)
        const facts = [
          {
            label: "Sample",
            value: item.isImaging ? "Imaging or scan" : item.specimenType,
          },
          {
            label: "Results",
            value: turnaroundLabel(item.fastestTurnaroundHours),
          },
          {
            label: "Home sample",
            value: item.homeCollection ? "Available from some labs" : null,
          },
          { label: "Price", value: price ? `From ${price}` : null },
        ].filter((fact): fact is { label: string; value: string } =>
          Boolean(fact.value)
        )
        return {
          title: item.name,
          description: price
            ? `Compare ${item.offerings.length} lab${item.offerings.length === 1 ? "" : "s"}, from ${price}.`
            : "A diagnostic test listed on SwasthoLink.",
          eyebrow: (
            <span className="flex flex-wrap gap-1.5">
              <Badge variant="secondary">
                {item.isImaging ? "Imaging" : "Lab test"}
              </Badge>
              {item.homeCollection ? (
                <Badge variant="outline">Home sample</Badge>
              ) : null}
            </span>
          ),
          body: (
            <>
              <JsonLd
                data={medicalTestData({
                  name: item.name,
                  path: slugRoute.test(item.slug),
                })}
              />
              <div className="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
                <section
                  aria-labelledby="test-preparation"
                  className="space-y-3 rounded-3xl bg-card p-5 shadow-sm shadow-foreground/5"
                >
                  <h2
                    id="test-preparation"
                    className="text-lg font-medium text-foreground"
                  >
                    How to prepare
                  </h2>
                  <p className="text-sm whitespace-pre-line text-muted-foreground">
                    {item.preparation ??
                      "No special preparation is listed. Ask the lab if you are unsure."}
                  </p>
                </section>
                {facts.length > 0 ? (
                  <dl className="grid h-fit gap-3 rounded-3xl bg-card p-5 shadow-sm shadow-foreground/5">
                    {facts.map((fact) => (
                      <div key={fact.label}>
                        <dt className="text-xs text-muted-foreground">
                          {fact.label}
                        </dt>
                        <dd className="font-medium text-foreground">
                          {fact.value}
                        </dd>
                      </div>
                    ))}
                  </dl>
                ) : null}
              </div>
              <section aria-labelledby="test-labs" className="space-y-4">
                <h2
                  id="test-labs"
                  className="text-xl font-medium text-foreground"
                >
                  Labs that offer it
                </h2>
                <OfferingList
                  empty="No approved lab offers this test yet."
                  rows={item.offerings.map((offering, index) => ({
                    key: `${offering.provider.slug ?? "lab"}-${index}`,
                    provider: offering.provider.name ?? "Approved lab",
                    providerHref: providerHref(offering.provider),
                    place:
                      [offering.place?.name, placeLabel(offering.place)]
                        .filter(Boolean)
                        .join(", ") || null,
                    price: formatMoney(offering.price),
                    notes: [
                      offering.homeCollection ? "Home sample" : null,
                      turnaroundLabel(offering.turnaroundHours)
                        ? `Result ${turnaroundLabel(offering.turnaroundHours)!.toLowerCase()}`
                        : null,
                    ],
                    detail:
                      offering.preparation &&
                      offering.preparation !== item.preparation ? (
                        <p className="pt-1 text-sm text-muted-foreground">
                          {offering.preparation}
                        </p>
                      ) : null,
                  }))}
                  action={() => (
                    <ButtonLink
                      size="sm"
                      href={`${siteConfig.portalUrl}/bookings/new`}
                    >
                      Book
                    </ButtonLink>
                  )}
                />
              </section>
              <ButtonLink
                variant="outline"
                href={directoryHref(routes.discovery.packages, {
                  q: item.name,
                })}
              >
                Packages with this test
              </ButtonLink>
            </>
          ),
        }
      }}
    />
  )
}

/** Title and description for the page, from the same read. */
export async function testMetadata(slug: string) {
  return itemMetadata(
    () => getTest(slug),
    slugRoute.test(slug),
    "A diagnostic test listed on SwasthoLink."
  )
}
