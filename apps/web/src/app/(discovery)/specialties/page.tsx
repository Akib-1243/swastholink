import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageBreadcrumb } from "@/components/common/page-breadcrumb"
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
      <PageBreadcrumb items={[{ label: "Specialties" }]} />
      <SpecialtyList searchParams={await searchParams} />
    </Container>
  )
}
