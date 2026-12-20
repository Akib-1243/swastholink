import { routes } from "@/config/routes"
import { FeaturedDirectoryList } from "@/features/public-directory"
import { getOrganizations } from "../api/get-organizations"
import { OrganizationCard } from "./organization-card"

export function FeaturedOrganizationList({
  title = "Organizations",
  description = "Hospitals, clinics, diagnostic centers and pharmacies on SwasthoLink.",
}: {
  readonly title?: string
  readonly description?: string
} = {}) {
  return (
    <FeaturedDirectoryList
      title={title}
      description={description}
      href={routes.discovery.organizations}
      linkLabel="All organizations"
      load={async () =>
        (await getOrganizations({ perPage: 6, sort: "name" })).data
      }
      itemKey={(item) => item.id}
      renderItem={(item) => <OrganizationCard organization={item} />}
    />
  )
}
