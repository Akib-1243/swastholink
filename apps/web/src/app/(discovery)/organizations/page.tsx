import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { OrganizationList } from "@/features/organizations"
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
    <Container size="xl" className="space-y-6 py-8">
      <PageIntro title={"Organizations"} description="Hospitals, clinics, diagnostic centers, pharmacies and telehealth providers that are approved on SwasthoLink." breadcrumb={[{ label: "Organizations" }]} />
      <OrganizationList searchParams={await searchParams} />
    </Container>
  )
}
