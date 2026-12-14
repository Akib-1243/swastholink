import { SectionEntry } from "@/components/layout/section-entry"
import { routes } from "@/config/routes"

export default function AppointmentsPage() {
  return (
    <SectionEntry
      title="Appointments"
      description="Manage scheduled care."
      links={[
        { label: "Upcoming appointments", href: routes.appointments.upcoming },
        { label: "Past appointments", href: routes.appointments.past },
        { label: "Book an appointment", href: routes.appointments.book },
      ]}
    />
  )
}
