import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { FaqContent } from "@/features/marketing"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "FAQ",
  description: "Answers for patients, professionals and organizations.",
  path: "/faq",
})

export default function FaqPage() {
  return (
    <Container size="lg" className="space-y-8 py-8">
      <PageIntro
        title="Frequently asked questions"
        description="Answers for patients, professionals and organizations."
      />
      <FaqContent />
    </Container>
  )
}
