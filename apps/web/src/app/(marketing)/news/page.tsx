import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { NewsContent } from "@/features/marketing"

/** PLACEHOLDER until a public articles API exists; kept out of search engines while empty. */
export const metadata: Metadata = { title: "News", robots: { index: false, follow: true } }

export default function NewsPage() {
  return (
    <Container size="xl" className="space-y-8 py-8">
      <PageIntro title="News" description="Announcements and articles from the SwasthoLink team." />
      <NewsContent />
    </Container>
  )
}
