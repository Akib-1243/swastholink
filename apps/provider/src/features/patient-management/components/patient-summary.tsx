import { StatGrid } from "@/components/shared/stat-grid"

export function PatientSummary() {
  return (
    <StatGrid
      stats={[
        { label: "Total patients", note: "Registered records", icon: "users" },
        { label: "Recently added", note: "New registrations", icon: "clock" },
        {
          label: "Active records",
          note: "Available records",
          icon: "activity",
        },
      ]}
    />
  )
}
