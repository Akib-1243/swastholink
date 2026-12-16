import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import {
  IntegrationDirectory,
  externalSystems,
} from "@/features/interoperability"

export const metadata: Metadata = { title: "External systems" }

export default function ExternalSystemsPage() {
  return (
    <>
      <PageHeader
        title="External systems"
        description="Healthcare and business systems you can connect."
      />
      <IntegrationDirectory title="System directory" types={externalSystems} />
    </>
  )
}
