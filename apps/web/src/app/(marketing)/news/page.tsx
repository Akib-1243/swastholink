import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { NewsContent } from "@/features/marketing"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "News and health guides",
  description: "Announcements from SwasthoLink and medically reviewed health guides.",
  path: "/news",
})

export default async function NewsPage({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  const { page, category } = await searchParams
  const pageNumber = typeof page === "string" && /^\d{1,4}$/.test(page) ? Math.max(1, Number(page)) : 1
  return (
    <Container size="xl" className="space-y-8 py-8">
      <PageIntro title="News and health guides" description="Announcements from the SwasthoLink team and health guides you can trust." />
      <NewsContent page={pageNumber} category={category === "news" || category === "health" ? category : undefined} />
    </Container>
  )
}
