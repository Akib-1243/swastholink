import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"

export const metadata: Metadata = { title: "Clinical notes" }

export default function ClinicalNotesPage() {
  return (
    <>
      <PageHeader
        title="Clinical notes"
        description="Write a structured consultation note."
      />
      <div className="grid items-start gap-6 lg:grid-cols-[1fr_20rem]">
        <Records kind="clinical-notes" />
        <GuidanceCard
          title="SOAP structure"
          points={[
            {
              title: "Subjective",
              description: "Symptoms and history reported by the patient",
            },
            { title: "Objective", description: "Findings and measurements" },
            { title: "Assessment", description: "Clinical impression" },
            { title: "Plan", description: "Next steps and follow-up" },
          ]}
        />
      </div>
    </>
  )
}
