import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { HelpContent } from "@/features/marketing"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Help",
  description: "Guides for using SwasthoLink.",
  path: "/help",
})

export default function HelpPage() {
  return (
    <Container size="xl" className="space-y-8 py-8">
      <PageIntro
        title="Help center"
        description="Step-by-step guides for patients, professionals and organizations."
      />
      <HelpContent />
    </Container>
  )
}
