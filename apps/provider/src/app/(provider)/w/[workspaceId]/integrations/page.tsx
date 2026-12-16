import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import {
  IntegrationDirectory,
  IntegrationSummary,
  serviceTypes,
} from "@/features/interoperability"

export const metadata: Metadata = { title: "Integrations" }

export default function IntegrationsPage() {
  return (
    <>
      <PageHeader
        title="Integrations"
        description="The services and systems that work with your practice."
      />
      <IntegrationSummary />
      <IntegrationDirectory
        title="Integration directory"
        types={serviceTypes}
      />
    </>
  )
}
