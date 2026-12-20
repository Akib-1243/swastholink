import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { IntegrationReconciliationView } from "@/features/interoperability"

export const metadata: Metadata = { title: "Reconciliation" }

export default function IntegrationsReconciliationPage() {
  return (
    <>
      <PageHeader
        title={"Reconciliation"}
        description={"Reconciling exchanged records with partners."}
      />
      <IntegrationReconciliationView />
    </>
  )
}
