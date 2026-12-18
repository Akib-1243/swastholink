import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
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
      <HelpContent />
    </Container>
  )
}
