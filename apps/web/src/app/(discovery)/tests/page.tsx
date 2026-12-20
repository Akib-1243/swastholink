import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { DiscoveryHero } from "@/components/common/discovery-hero"
import { TestList } from "@/features/tests"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Tests",
  description: "Diagnostic and laboratory tests listed on SwasthoLink.",
  path: "/tests",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <>
      <DiscoveryHero
        title="Lab tests"
        description="Compare labs near you, see how to prepare, and book a visit or a home sample."
        breadcrumb={[{ label: "Lab tests" }]}
      />
      <Container size="xl" className="py-8">
        <TestList searchParams={await searchParams} />
      </Container>
    </>
  )
}
