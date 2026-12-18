import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { SpecialtyList } from "@/features/specialties"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Specialties",
  description: "Browse medical specialties and the professionals who practise them.",
  path: "/specialties",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageIntro title={"Specialties"} description="Areas of medicine, from cardiology to pediatrics. Open one to see its professionals." breadcrumb={[{ label: "Specialties" }]} />
      <SpecialtyList searchParams={await searchParams} />
    </Container>
  )
}
