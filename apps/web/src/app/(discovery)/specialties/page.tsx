import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { DiscoveryHero } from "@/components/common/discovery-hero"
import { SpecialtyList } from "@/features/specialties"
import { pageMetadata } from "@/lib/seo/metadata"
import { AvailabilityNote } from "@/components/common/availability-note"

export const metadata: Metadata = pageMetadata({
  title: "Specialties",
  description:
    "Browse medical specialties and the professionals who practise them.",
  path: "/specialties",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <>
      <DiscoveryHero
        title="Specialities"
        description="Not sure which doctor you need? Pick what's bothering you. For anything that doesn't fit, start with general medicine."
        breadcrumb={[{ label: "Specialities" }]}
      />
      <Container size="xl" className="py-8">
        <SpecialtyList searchParams={await searchParams} />
        <div className="mt-8">
          <AvailabilityNote />
        </div>
      </Container>
    </>
  )
}
