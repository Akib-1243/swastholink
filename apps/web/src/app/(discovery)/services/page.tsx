import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageBreadcrumb } from "@/components/common/page-breadcrumb"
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
      <PageBreadcrumb items={[{ label: "Services" }]} />
      <ServiceList searchParams={await searchParams} />
    </Container>
  )
}
