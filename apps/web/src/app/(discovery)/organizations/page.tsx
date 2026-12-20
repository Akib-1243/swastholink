import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { DiscoveryHero } from "@/components/common/discovery-hero"
import {
  EmergencyNotice,
  OrganizationList,
  OrganizationTypeBrowser,
} from "@/features/organizations"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Organizations",
  description: "Find hospitals, clinics, diagnostic centers and pharmacies.",
  path: "/organizations",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <>
      <DiscoveryHero
        title="Hospitals, clinics and labs"
        description="Find places near you, see their departments, doctors and tests, and get directions."
        breadcrumb={[{ label: "Hospitals and clinics" }]}
      />
      <Container size="xl" className="space-y-10 py-8">
        <EmergencyNotice />
        <OrganizationTypeBrowser />
        <OrganizationList searchParams={await searchParams} />
      </Container>
    </>
  )
}
