import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"

export const metadata: Metadata = { title: "Allergies" }

export default function AllergiesPage() {
  return (
    <>
      <PageHeader
        title="Allergies"
        description="Allergies, reactions and safety alerts."
      />
      <Records kind="allergies" />
      <GuidanceCard
        title="Before you rely on an allergy record"
        points={[
          {
            title: "Check it",
            description:
              "Confirm the substance, reaction, severity and verification status.",
          },
          {
            title: "Record its source",
            description: "Note the onset and who reported the reaction.",
          },
        ]}
      />
    </>
  )
}
