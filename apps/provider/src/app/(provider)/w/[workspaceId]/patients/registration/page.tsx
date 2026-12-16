import { Connections } from "@/features/workspace/patients"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"

export const metadata: Metadata = { title: "Patient registration" }

export default function PatientRegistrationPage() {
  return (
    <>
      <PageHeader
        title="Patient registration"
        description="Connect an existing patient profile to this workspace."
      />
      <div className="grid items-start gap-6 lg:grid-cols-[1fr_20rem]">
        <Connections mode="registration" />
        <GuidanceCard
          title="Before you register"
          points={[
            {
              title: "Identity",
              description: "Check the name and date of birth with the patient.",
            },
            {
              title: "Contact",
              description: "Confirm the phone number and email address.",
            },
            {
              title: "Health information",
              description: "Review it with the patient before you submit.",
            },
          ]}
        />
      </div>
    </>
  )
}
