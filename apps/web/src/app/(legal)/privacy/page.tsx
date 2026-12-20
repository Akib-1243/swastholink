import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PrivacyNotice } from "@/features/marketing"

/** PLACEHOLDER: outline only until the owner approves the text, so it is not indexed. */
export const metadata: Metadata = {
  title: "Privacy notice",
  robots: { index: false, follow: true },
}

export default function PrivacyPage() {
  return (
    <Container size="lg" className="py-8">
      <PrivacyNotice />
    </Container>
  )
}
