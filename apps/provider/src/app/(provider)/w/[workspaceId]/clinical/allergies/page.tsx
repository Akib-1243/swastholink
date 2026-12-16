import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"
import { AllergyList } from "@/features/clinical-records"

export const metadata: Metadata = { title: "Allergies" }

export default function AllergiesPage() {
  return (
    <>
      <PageHeader
        title="Allergies"
        description="Allergies, reactions and safety alerts."
        actions={<Button disabled>Add allergy</Button>}
      />
      <AllergyList />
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
