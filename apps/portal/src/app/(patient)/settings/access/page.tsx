import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AccessLog } from "@/features/consent"

export const metadata: Metadata = { title: "Access history" }

export default function AccessPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Access history"
        description="Every time a clinician opened one of your records, with the consent that allowed it."
      />
      <AccessLog />
    </Container>
  )
}
