import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ContentJobOpeningsView } from "@/features/content-management"

export const metadata: Metadata = { title: "Job openings" }

export default function ContentJobOpeningsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Job openings"
        description="Open roles shown on the careers page."
      />
      <QueryProvider>
        <ContentJobOpeningsView />
      </QueryProvider>
    </Container>
  )
}
