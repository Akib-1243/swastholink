import Link from "next/link"
import { IntelligenceActivity } from "@/features/intelligence"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Intelligence" }

export default function IntelligencePage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Intelligence"
        description="Review your recent synthetic document activity."
      />
      <Link href="/intelligence/assistant" className="underline">
        Try the fictional assistant
      </Link>
      <IntelligenceActivity />
    </Container>
  )
}
