import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Diagnoses" }

export default function DiagnosesPage() {
  return (
    <>
      <PageHeader
        title="Diagnoses"
        description="Documented conditions, codes and clinical status."
      />
      <Records kind="diagnoses" />
    </>
  )
}
