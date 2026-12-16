import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"
import { PatientRegistrationForm } from "@/features/patient-management"

export const metadata: Metadata = { title: "Patient registration" }

export default async function PatientRegistrationPage({
  params,
}: {
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Patient registration"
        description="Identity, contact and essential health information."
      />
      <div className="grid items-start gap-6 lg:grid-cols-[1fr_20rem]">
        <PatientRegistrationForm workspaceId={workspaceId} />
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
