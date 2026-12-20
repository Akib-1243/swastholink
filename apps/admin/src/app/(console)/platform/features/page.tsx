import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { PlatformFeaturesView } from "@/features/platform-management"

export const metadata: Metadata = { title: "Features" }

export default function PlatformFeaturesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Features"}
        description={"Master data that drives platform features."}
      />
      <QueryProvider>
        <PlatformFeaturesView />
      </QueryProvider>
    </Container>
  )
}
