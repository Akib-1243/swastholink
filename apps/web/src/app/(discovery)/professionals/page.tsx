import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageBreadcrumb } from "@/components/common/page-breadcrumb"
import { ProfessionalList } from "@/features/professionals"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Professionals",
  description: "Find doctors, nurses, pharmacists and other healthcare professionals.",
  path: "/professionals",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageBreadcrumb items={[{ label: "Professionals" }]} />
      <ProfessionalList searchParams={await searchParams} />
    </Container>
  )
}
