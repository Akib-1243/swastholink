import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DiagnosticOrderList } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Diagnostic orders" }

export default function DiagnosticOrdersPage() {
  return (
    <>
      <PageHeader
        title="Diagnostic orders"
        description="Laboratory, imaging and other requests."
        actions={<Button disabled>New order</Button>}
      />
      <DiagnosticOrderList />
    </>
  )
}
