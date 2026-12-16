import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DiagnosisList } from "@/features/clinical-records"

export const metadata: Metadata = { title: "Diagnoses" }

export default function DiagnosesPage() {
  return (
    <>
      <PageHeader
        title="Diagnoses"
        description="Documented conditions, codes and clinical status."
        actions={<Button disabled>Add diagnosis</Button>}
      />
      <DiagnosisList />
    </>
  )
}
