import { Orders } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Order details" }

export default function DiagnosticOrderPage() {
  return (
    <>
      <PageHeader
        title="Order details"
        description="The test, its specimen and its progress."
      />
      <Orders />
    </>
  )
}
