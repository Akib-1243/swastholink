import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseMedicalTransfersView } from "@/features/response"

export const metadata: Metadata = { title: "Medical Transfers" }

export default function ResponseMedicalTransfersPage() {
  return (
    <>
      <PageHeader
        title={"Medical Transfers"}
        description={"Inter-facility medical transfers."}
      />
      <ResponseMedicalTransfersView />
    </>
  )
}
