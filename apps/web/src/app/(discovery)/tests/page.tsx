import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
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
      <PageIntro title={"Diagnostic tests"} description="Lab and imaging tests, with the specimen each one needs." breadcrumb={[{ label: "Tests" }]} />
      <TestList searchParams={await searchParams} />
    </Container>
  )
}
