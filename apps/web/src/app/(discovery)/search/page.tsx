import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { SearchResults } from "@/features/search"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Search",
  description:
    "Search professionals, organizations, specialties, services, tests and packages.",
  path: "/search",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <Container size="xl" className="py-8">
      <SearchResults searchParams={await searchParams} />
    </Container>
  )
}
