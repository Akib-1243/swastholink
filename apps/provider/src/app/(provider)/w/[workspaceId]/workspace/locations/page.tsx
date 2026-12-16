import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { LocationList } from "@/features/workspace"

export const metadata: Metadata = { title: "Locations" }

export default function LocationsPage() {
  return (
    <>
      <PageHeader
        title="Locations"
        description="Branches and facilities of the organization."
        actions={<Button disabled>Add location</Button>}
      />
      <LocationList />
    </>
  )
}
