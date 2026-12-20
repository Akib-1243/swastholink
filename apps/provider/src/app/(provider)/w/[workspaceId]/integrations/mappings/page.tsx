import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { IntegrationMappingsView } from "@/features/interoperability"

export const metadata: Metadata = { title: "Mappings" }

export default function IntegrationsMappingsPage() {
  return (
    <>
      <PageHeader
        title={"Mappings"}
        description={"Field mappings used by the integration gateway."}
      />
      <IntegrationMappingsView />
    </>
  )
}
