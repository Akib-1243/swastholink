import type { PublicPackage } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { Card, CardContent, CardHeader, CardTitle } from "@swastholink/ui/components/card"
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from "@swastholink/ui/components/table"
import Link from "next/link"
import { routes, slugRoute } from "@/config/routes"
import { itemMetadata } from "@/lib/seo/metadata"
import { DirectoryDetails, organizationTypeLabel, professionLabel } from "@/features/public-directory"
import { getPackage } from "../api/get-packages"
import { formatPrice } from "../utils/package-price"

function providerHref(provider: PublicPackage["provider"]) {
  if (!provider.type || !provider.slug) return null
  return provider.kind === "organization"
    ? slugRoute.organizationType(provider.type, provider.slug)
    : slugRoute.profession(provider.type, provider.slug)
}

export function PackageDetails({ slug }: { readonly slug: string }) {
  return (
    <DirectoryDetails
      load={() => getPackage(slug)}
      breadcrumb={[{ label: "Packages", href: routes.discovery.packages }]}
      backHref={routes.discovery.packages}
      backLabel="All packages"
      render={(item) => {
        const href = providerHref(item.provider)
        const kind = item.provider.type
          ? item.provider.kind === "organization"
            ? organizationTypeLabel(item.provider.type)
            : professionLabel(item.provider.type)
          : null
        return {
          title: item.name,
          description: item.provider.name ? `${formatPrice(item.price)} · offered by ${item.provider.name}` : formatPrice(item.price),
          body: (
            <>
              <div className="grid gap-4 md:grid-cols-[2fr_1fr]">
                <Card>
                  <CardHeader>
                    <CardTitle>
                      <h2 className="text-base font-medium">What is included</h2>
                    </CardTitle>
                  </CardHeader>
                  <CardContent>
                    {item.items.length === 0 ? (
                      <p className="text-sm text-muted-foreground">No items are listed yet.</p>
                    ) : (
                      <Table>
                        <TableHeader>
                          <TableRow>
                            <TableHead>Item</TableHead>
                            <TableHead>Kind</TableHead>
                            <TableHead className="text-right">Quantity</TableHead>
                          </TableRow>
                        </TableHeader>
                        <TableBody>
                          {item.items.map((entry) => (
                            <TableRow key={entry.id}>
                              <TableCell className="whitespace-normal">{entry.name}</TableCell>
                              <TableCell>
                                <Badge variant="outline">{entry.kind === "test" ? "Test" : "Service"}</Badge>
                              </TableCell>
                              <TableCell className="text-right">{entry.quantity}</TableCell>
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
                      <p className="text-2xl font-medium text-foreground">{formatPrice(item.price)}</p>
                    </div>
                    <div>
                      <p className="text-sm text-muted-foreground">Offered by</p>
                      {item.provider.name ? (
                        href ? (
                          <Link href={href} className="font-medium text-primary underline-offset-4 hover:underline">
                            {item.provider.name}
                          </Link>
                        ) : (
                          <p className="font-medium text-foreground">{item.provider.name}</p>
                        )
                      ) : (
                        <p className="text-foreground">Not available</p>
                      )}
                      {kind ? <p className="text-sm text-muted-foreground">{kind}</p> : null}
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
  return itemMetadata(() => getPackage(slug), slugRoute.package(slug), "A health package from an approved provider on SwasthoLink.")
}
