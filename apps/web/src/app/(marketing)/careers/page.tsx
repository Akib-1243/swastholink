import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { CareersContent } from "@/features/marketing"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Careers",
  description: "Work with us on connected, consent-first healthcare.",
  path: "/careers",
})

export default function CareersPage() {
  return (
    <Container size="xl" className="space-y-8 py-8">
      <PageIntro
        title="Careers"
        description="Work with us on connected, consent-first healthcare for Bangladesh."
      />
      <CareersContent />
    </Container>
  )
}
