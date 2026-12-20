import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareEscalationsView } from "@/features/care"

export const metadata: Metadata = { title: "Escalations" }

export default function CareEscalationsPage() {
  return (
    <>
      <PageHeader
        title={"Escalations"}
        description={"Raised concerns awaiting resolution."}
      />
      <CareEscalationsView />
    </>
  )
}
