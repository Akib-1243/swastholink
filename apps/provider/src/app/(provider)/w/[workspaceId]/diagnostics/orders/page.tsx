import { Orders } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Diagnostic orders" }

export default function DiagnosticOrdersPage() {
  return (
    <>
      <PageHeader
        title="Diagnostic orders"
        description="Laboratory, imaging and other requests."
      />
      <Orders />
    </>
  )
}
