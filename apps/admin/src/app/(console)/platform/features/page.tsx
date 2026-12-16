import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Features" }

export default function PlatformFeaturesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Features" description="Platform — Features." />
      {/* Future implementation (SL-PG-ADMIN-066): <PlatformFeaturesContent /> */}
    </Container>
  )
}
