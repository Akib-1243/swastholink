import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { DiscoveryHero } from "@/components/common/discovery-hero"
import { PackageList } from "@/features/packages"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Packages",
  description: "Health packages that bundle services and tests at one price.",
  path: "/packages",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <>
      <DiscoveryHero
        title="Health packages"
        description="Several tests together, usually for less than booking each one. Most can be done in one visit or at home."
        breadcrumb={[{ label: "Health packages" }]}
      />
      <Container size="xl" className="py-8">
        <PackageList searchParams={await searchParams} />
      </Container>
    </>
  )
}
