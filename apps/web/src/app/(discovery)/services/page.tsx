import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { ServiceList } from "@/features/services"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Services",
  description: "Healthcare services offered by organizations and professionals on SwasthoLink.",
  path: "/services",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageIntro title={"Services"} description="Healthcare services such as consultations, vaccination and home care." breadcrumb={[{ label: "Services" }]} />
      <ServiceList searchParams={await searchParams} />
    </Container>
  )
}
