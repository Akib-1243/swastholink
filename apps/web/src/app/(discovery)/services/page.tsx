import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { DiscoveryHero } from "@/components/common/discovery-hero"
import { ServiceList } from "@/features/services"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Services",
  description:
    "Healthcare services offered by organizations and professionals on SwasthoLink.",
  path: "/services",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <>
      <DiscoveryHero
        title="Care at home and more"
        description="Nurses, physiotherapists, sample collection and medicine delivery, booked in a few taps."
        breadcrumb={[{ label: "Services" }]}
      />
      <Container size="xl" className="py-8">
        <ServiceList searchParams={await searchParams} />
      </Container>
    </>
  )
}
