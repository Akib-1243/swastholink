import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { DetailList } from "@/components/shared/detail-list"

const groups = [
  {
    title: "Clinical overview",
    description: "Summary of the patient's health information",
    fields: ["Blood group", "Allergy status", "Current conditions"],
  },
  {
    title: "Vital signs",
    description: "Measurements and observations",
    fields: [
      "Blood pressure",
      "Heart rate",
      "Temperature",
      "Respiratory rate",
      "Oxygen saturation",
      "Weight",
    ],
  },
  {
    title: "Medical background",
    description: "Relevant clinical history",
    fields: [
      "Medical conditions",
      "Surgical history",
      "Family history",
      "Known allergies",
    ],
  },
  {
    title: "Lifestyle and care",
    description: "Additional health context",
    fields: [
      "Current medications",
      "Lifestyle notes",
      "Immunization history",
      "Emergency information",
    ],
  },
] as const

export function PatientHealthProfile() {
  return (
    <div className="space-y-6">
      {groups.map((group) => (
        <Card key={group.title}>
          <CardHeader>
            <CardTitle>
              <h2>{group.title}</h2>
            </CardTitle>
            <CardDescription>{group.description}</CardDescription>
          </CardHeader>
          <CardContent>
            <DetailList items={group.fields.map((label) => ({ label }))} />
          </CardContent>
        </Card>
      ))}
    </div>
  )
}
