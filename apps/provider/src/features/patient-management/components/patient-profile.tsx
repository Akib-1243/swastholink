import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { DetailList } from "@/components/shared/detail-list"
import { StatGrid } from "@/components/shared/stat-grid"

const groups = [
  {
    title: "Personal details",
    fields: [
      "Full name",
      "Date of birth",
      "Gender",
      "Patient ID",
      "Email address",
      "Phone number",
    ],
  },
  {
    title: "Health summary",
    fields: ["Blood group", "Known allergies", "Medical conditions"],
  },
] as const

export function PatientProfile() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Encounters", icon: "calendar" },
          { label: "Prescriptions", icon: "pill" },
          { label: "Diagnostics", icon: "flask" },
          { label: "Timeline events", icon: "clock" },
        ]}
      />
      {groups.map((group) => (
        <Card key={group.title}>
          <CardHeader>
            <CardTitle>
              <h2>{group.title}</h2>
            </CardTitle>
          </CardHeader>
          <CardContent>
            <DetailList items={group.fields.map((label) => ({ label }))} />
          </CardContent>
        </Card>
      ))}
    </div>
  )
}
