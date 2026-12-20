import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PromotionsView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Promotions" }

export default function PromotionsPage() {
  return (
    <>
      <PageHeader
        title={"Promotions"}
        description={"Promotions running on services."}
      />
      <PromotionsView />
    </>
  )
}
