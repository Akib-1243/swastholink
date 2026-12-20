import { ButtonLink } from "@swastholink/ui/components/button"
import { siteConfig } from "@/config/site"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@swastholink/ui/components/table"
import Link from "next/link"
import { routes, slugRoute } from "@/config/routes"
import { itemMetadata } from "@/lib/seo/metadata"
import {
  DirectoryDetails,
  formatMoney,
  organizationTypeLabel,
  professionLabel,
  providerHref,
} from "@/features/public-directory"
import { getPackage } from "../api/get-packages"
import { audienceLabel, formatPrice } from "../utils/package-price"

export function PackageDetails({ slug }: { readonly slug: string }) {
  return (
    <DirectoryDetails
      load={() => getPackage(slug)}
      breadcrumb={[{ label: "Packages", href: routes.discovery.packages }]}
      backHref={routes.discovery.packages}
      backLabel="All packages"
      render={(item) => {
        const href = providerHref(item.provider)
        const audience = audienceLabel(item)
        const was = formatMoney(item.compareAt)
        const kind = item.provider.type
          ? item.provider.kind === "organization"
            ? organizationTypeLabel(item.provider.type)
            : professionLabel(item.provider.type)
          : null
        return {
          title: item.name,
          description:
            item.summary ??
            (item.provider.name
              ? `${formatPrice(item.price)} · offered by ${item.provider.name}`
              : formatPrice(item.price)),
          eyebrow: (
            <span className="flex flex-wrap gap-1.5">
              {audience ? (
                <Badge variant="secondary">For {audience.toLowerCase()}</Badge>
              ) : null}
              {item.homeCollection ? (
                <Badge variant="outline">Home sample</Badge>
              ) : null}
            </span>
          ),
          actions: (
            <ButtonLink size="lg" href={`${siteConfig.portalUrl}/bookings/new`}>
              Book this package
            </ButtonLink>
          ),
          body: (
            <>
              {item.description ? (
                <section aria-labelledby="package-about" className="space-y-2">
                  <h2
                    id="package-about"
                    className="text-xl font-medium text-foreground"
                  >
                    About this package
                  </h2>
                  <p className="whitespace-pre-line text-muted-foreground">
                    {item.description}
                  </p>
                </section>
              ) : null}
              <div className="grid gap-4 md:grid-cols-[2fr_1fr]">
                <Card>
                  <CardHeader>
                    <CardTitle>
                      <h2 className="text-base font-medium">
                        What is included
                      </h2>
                    </CardTitle>
                  </CardHeader>
                  <CardContent>
                    {item.items.length === 0 ? (
                      <p className="text-sm text-muted-foreground">
                        No items are listed yet.
                      </p>
                    ) : (
                      <Table>
                        <TableHeader>
                          <TableRow>
                            <TableHead>Item</TableHead>
                            <TableHead>Kind</TableHead>
                            <TableHead className="text-right">
                              Quantity
                            </TableHead>
                          </TableRow>
                        </TableHeader>
                        <TableBody>
                          {item.items.map((entry) => (
                            <TableRow key={entry.id}>
                              <TableCell className="whitespace-normal">
                                {entry.name}
                              </TableCell>
                              <TableCell>
                                <Badge variant="outline">
                                  {entry.kind === "test" ? "Test" : "Service"}
                                </Badge>
                              </TableCell>
                              <TableCell className="text-right">
                                {entry.quantity}
                              </TableCell>
                            </TableRow>
                          ))}
                        </TableBody>
                      </Table>
                    )}
                  </CardContent>
                </Card>
                <Card className="h-fit">
                  <CardContent className="space-y-4">
                    <div>
                      <p className="text-sm text-muted-foreground">Price</p>
                      <p className="flex flex-wrap items-baseline gap-2">
                        <span className="text-2xl font-medium text-foreground">
                          {formatPrice(item.price)}
                        </span>
                        {was ? (
                          <s className="text-muted-foreground">{was}</s>
                        ) : null}
                      </p>
                    </div>
                    {item.validityDays ? (
                      <div>
                        <p className="text-sm text-muted-foreground">
                          Valid for
                        </p>
                        <p className="font-medium text-foreground">
                          {item.validityDays} days after booking
                        </p>
                      </div>
                    ) : null}
                    <div>
                      <p className="text-sm text-muted-foreground">
                        Offered by
                      </p>
                      {item.provider.name ? (
                        href ? (
                          <Link
                            href={href}
                            className="font-medium text-primary underline-offset-4 hover:underline"
                          >
                            {item.provider.name}
                          </Link>
                        ) : (
                          <p className="font-medium text-foreground">
                            {item.provider.name}
                          </p>
                        )
                      ) : (
                        <p className="text-foreground">Not available</p>
                      )}
                      {kind ? (
                        <p className="text-sm text-muted-foreground">{kind}</p>
                      ) : null}
                    </div>
                  </CardContent>
                </Card>
              </div>
            </>
          ),
        }
      }}
    />
  )
}

/** Title and description for the page, from the same read. */
export async function packageMetadata(slug: string) {
  return itemMetadata(
    () => getPackage(slug),
    slugRoute.package(slug),
    "A health package from an approved provider on SwasthoLink."
  )
}
