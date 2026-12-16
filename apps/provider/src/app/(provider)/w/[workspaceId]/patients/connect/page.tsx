import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"
import { ConnectionRequestForm } from "@/features/patient-connections"

export const metadata: Metadata = { title: "Connect with patients" }

export default function PatientConnectPage() {
  return (
    <>
      <PageHeader
        title="Connect with patients"
        description="Invite a patient, or connect to an existing record."
      />
      <div className="grid items-start gap-6 lg:grid-cols-[1fr_20rem]">
        <ConnectionRequestForm />
        <GuidanceCard
          title="Before you connect"
          points={[
            {
              title: "Identity",
              description:
                "Confirm that the record belongs to the right patient.",
            },
            {
              title: "Consent",
              description: "Follow the patient's consent and sharing choices.",
            },
            {
              title: "Permission",
              description: "Ask only for the access this care needs.",
            },
          ]}
        />
      </div>
    </>
  )
}
