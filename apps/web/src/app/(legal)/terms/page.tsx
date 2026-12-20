import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { TermsNotice } from "@/features/marketing"

/** PLACEHOLDER: outline only until the owner approves the text, so it is not indexed. */
export const metadata: Metadata = {
  title: "Terms of use",
  robots: { index: false, follow: true },
}

export default function TermsPage() {
  return (
    <Container size="lg" className="py-8">
      <TermsNotice />
    </Container>
  )
}
