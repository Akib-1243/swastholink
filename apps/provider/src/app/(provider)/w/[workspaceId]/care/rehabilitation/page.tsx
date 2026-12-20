import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareRehabilitationView } from "@/features/care"

export const metadata: Metadata = { title: "Rehabilitation" }

export default function CareRehabilitationPage() {
  return (
    <>
      <PageHeader
        title={"Rehabilitation"}
        description={"Rehabilitation plans and progress."}
      />
      <CareRehabilitationView />
    </>
  )
}
