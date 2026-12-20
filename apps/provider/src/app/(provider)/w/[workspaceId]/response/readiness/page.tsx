import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseReadinessView } from "@/features/response"

export const metadata: Metadata = { title: "Readiness" }

export default function ResponseReadinessPage() {
  return (
    <>
      <PageHeader
        title={"Readiness"}
        description={"Team and equipment readiness checks."}
      />
      <ResponseReadinessView />
    </>
  )
}
