import { OrganizationPage } from "@/features/workspace/organization"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Organization profile" }

export default function OrganizationProfilePage() {
  return (
    <>
      <PageHeader
        title="Organization profile"
        description="Identity, contact details and address."
      />
      <OrganizationPage view="profile" />
    </>
  )
}
