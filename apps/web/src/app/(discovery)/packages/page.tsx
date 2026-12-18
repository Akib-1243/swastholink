import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageBreadcrumb } from "@/components/common/page-breadcrumb"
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
    <Container size="xl" className="space-y-6 py-8">
      <PageBreadcrumb items={[{ label: "Packages" }]} />
      <PackageList searchParams={await searchParams} />
    </Container>
  )
}
