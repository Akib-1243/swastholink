import { Card, CardContent } from "@swastholink/ui/components/card"
import Link from "next/link"
import { routes, slugRoute } from "@/config/routes"
import { itemMetadata } from "@/lib/seo/metadata"
import { DirectoryDetails, directoryHref } from "@/features/public-directory"
import { getService } from "../api/get-services"

/**
 * Today the API sends the name and description. Where the service is
 * offered, and its price range, follow once Laravel publishes them.
 */
export function ServiceDetails({ slug }: { readonly slug: string }) {
  return (
    <DirectoryDetails
      load={() => getService(slug)}
      breadcrumb={[{ label: "Services", href: routes.discovery.services }]}
      backHref={routes.discovery.services}
      backLabel="All services"
      render={(item) => ({
        title: item.name,
        description: item.description ?? undefined,
        body: (
          <>
            <Card>
              <CardContent className="space-y-3">
                <h2 className="text-base font-medium text-foreground">About this service</h2>
                <p className="text-sm text-muted-foreground">
                  {item.description ?? "A description has not been published yet."}
                </p>
                <p className="text-sm">
                  <Link
                    className="text-primary underline-offset-4 hover:underline"
                    href={directoryHref(routes.discovery.search, { q: item.name, category: "packages" })}
                  >
                    Find packages that include {item.name}
                  </Link>
                </p>
              </CardContent>
            </Card>
          </>
        ),
      })}
    />
  )
}

/** Title and description for the page, from the same read. */
export async function serviceMetadata(slug: string) {
  return itemMetadata(() => getService(slug), slugRoute.service(slug), "A healthcare service listed on SwasthoLink.")
}
