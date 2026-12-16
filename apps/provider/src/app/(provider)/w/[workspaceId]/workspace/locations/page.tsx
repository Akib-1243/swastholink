import { OrganizationPage } from "@/features/workspace/organization"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Locations" }

export default function LocationsPage() {
  return (
    <>
      <PageHeader
        title="Locations"
        description="Branches and facilities of the organization."
      />
      <OrganizationPage view="locations" />
    </>
  )
}
