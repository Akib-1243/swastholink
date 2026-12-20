import { routes } from "@/config/routes"
import { FeaturedDirectoryList } from "@/features/public-directory"
import { getPackages } from "../api/get-packages"
import { PackageCard } from "./package-card"

/** A few health check-up packages for the home page; hidden when none are published. */
export function FeaturedPackageList({
  title = "Health check-up packages",
  description = "Bundled tests at one price, for women, men, families and older adults.",
}: {
  readonly title?: string
  readonly description?: string
} = {}) {
  return (
    <FeaturedDirectoryList
      title={title}
      description={description}
      href={routes.discovery.packages}
      linkLabel="All packages"
      load={async () => (await getPackages({ perPage: 3, sort: "name" })).data}
      itemKey={(item) => item.id}
      renderItem={(item) => <PackageCard healthPackage={item} />}
    />
  )
}
