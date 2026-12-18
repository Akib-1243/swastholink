import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { SearchResults } from "@/features/search"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Search",
  description: "Search professionals, organizations, specialties, services, tests and packages.",
  path: "/search",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageIntro title={"Search"} description="Search across professionals, organizations, specialties, services, tests and packages." breadcrumb={[{ label: "Search" }]} />
      <SearchResults searchParams={await searchParams} />
    </Container>
  )
}
