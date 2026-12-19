import { buttonVariants } from "@swastholink/ui/components/button"
import Link from "next/link"
import { cn } from "@swastholink/ui/lib/utils"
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
      <Link
        href="/intelligence/assistant"
        className={cn(
          buttonVariants({ variant: "outline", size: "sm" }),
          "min-h-11 w-full sm:min-h-8 sm:w-auto"
        )}
      >
        Try the fictional assistant
      </Link>
      <IntelligenceActivity />
    </Container>
  )
}
