import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { DiscoveryHero } from "@/components/common/discovery-hero"
import {
  ProfessionalList,
  ProfessionBrowser,
  VerificationNote,
} from "@/features/professionals"
import { FeaturedSpecialtyList } from "@/features/specialties"
import { pageMetadata } from "@/lib/seo/metadata"
import { AvailabilityNote } from "@/components/common/availability-note"

export const metadata: Metadata = pageMetadata({
  title: "Professionals",
  description:
    "Find doctors, nurses, pharmacists and other healthcare professionals.",
  path: "/professionals",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <>
      <DiscoveryHero
        title="Find a healthcare professional"
        description="Search by name, speciality or problem. Every professional on SwasthoLink is checked before they can take bookings."
        breadcrumb={[{ label: "Find a professional" }]}
      />
      <Container size="xl" className="pt-8">
        <ProfessionBrowser />
      </Container>
      <FeaturedSpecialtyList
        title="Popular specialities"
        description="Not sure who to see? Start with what's bothering you."
      />
      <Container size="xl" className="space-y-10 pb-8">
        <section aria-labelledby="all-professionals" className="space-y-4">
          <h2
            id="all-professionals"
            className="text-2xl font-medium tracking-tight text-foreground"
          >
            All professionals
          </h2>
          <ProfessionalList searchParams={await searchParams} />
        </section>
        <AvailabilityNote />

        <VerificationNote />
      </Container>
    </>
  )
}
