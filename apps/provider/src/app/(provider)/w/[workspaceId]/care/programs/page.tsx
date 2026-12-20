import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareProgramsView } from "@/features/care"

export const metadata: Metadata = { title: "Programs" }

export default function CareProgramsPage() {
  return (
    <>
      <PageHeader
        title={"Programs"}
        description={"Structured care programs on offer."}
      />
      <CareProgramsView />
    </>
  )
}
