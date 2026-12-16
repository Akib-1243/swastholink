import { EmptyState } from "@swastholink/ui/components/empty-state"
import { DetailList } from "@/components/shared/detail-list"
import { SectionCard } from "@/components/shared/section-card"

export function AppointmentDetails({
  appointmentId,
}: {
  readonly appointmentId: string
}) {
  return (
    <div className="space-y-6">
      <SectionCard title="Patient information">
        <DetailList
          items={[
            { label: "Patient name" },
            { label: "Patient ID" },
            { label: "Contact information" },
            { label: "Appointment reference", value: appointmentId },
          ]}
        />
      </SectionCard>
      <SectionCard title="Visit information">
        <DetailList
          items={[
            { label: "Appointment date" },
            { label: "Appointment time" },
            { label: "Visit location" },
            { label: "Duration" },
          ]}
        />
      </SectionCard>
      <SectionCard title="Visit notes">
        <EmptyState
          icon="file-text"
          title="No visit notes to show"
          description="Notes and instructions for this visit will be listed here."
        />
      </SectionCard>
    </div>
  )
}
