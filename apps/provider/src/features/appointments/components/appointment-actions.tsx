import { Button } from "@swastholink/ui/components/button"
import { SectionCard } from "@/components/shared/section-card"
import { DetailList } from "@/components/shared/detail-list"

export function AppointmentActions() {
  return (
    <SectionCard title="Appointment status">
      <DetailList items={[{ label: "Status" }]} />
      <div className="grid gap-2">
        <Button disabled>Confirm appointment</Button>
        <Button variant="outline" disabled>
          Cancel appointment
        </Button>
        <Button variant="outline" disabled>
          Contact patient
        </Button>
      </div>
    </SectionCard>
  )
}
