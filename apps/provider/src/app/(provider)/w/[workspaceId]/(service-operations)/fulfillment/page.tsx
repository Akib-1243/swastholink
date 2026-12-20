import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FulfillmentView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Fulfillment" }

export default function FulfillmentPage() {
  return (
    <>
      <PageHeader
        title={"Fulfillment"}
        description={"Fulfillment work for service orders."}
      />
      <FulfillmentView />
    </>
  )
}
