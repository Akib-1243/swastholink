import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageBreadcrumb } from "@/components/common/page-breadcrumb"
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
    <Container size="xl" className="space-y-6 py-8">
      <PageBreadcrumb items={[{ label: "Tests" }]} />
      <TestList searchParams={await searchParams} />
    </Container>
  )
}
