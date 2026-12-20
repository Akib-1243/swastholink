import { slugRoute } from "@/config/routes"
import {
  organizationTypeOptions,
  TypeBrowser,
} from "@/features/public-directory"
import { organizationTypeDescriptions } from "../utils/organization-copy"

/** "Browse by type": one card per organization type Laravel publishes. */
export function OrganizationTypeBrowser() {
  return (
    <TypeBrowser
      id="browse-organization-types"
      title="Browse by type"
      items={organizationTypeOptions.map((option) => ({
        label: option.label,
        description: organizationTypeDescriptions[option.value],
        href: slugRoute.organizationCategory(option.value),
      }))}
    />
  )
}
