import type { HealthSectionName, HealthSections } from "@swastholink/contracts"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"

const labels: Record<HealthSectionName, string> = {
  allergies: "Allergies",
  diagnoses: "Diagnoses",
  observations: "Observations",
  encounters: "Encounters",
  reports: "Reports",
}
const names = Object.keys(labels) as HealthSectionName[]

export function HealthSectionCards({
  sections,
}: {
  readonly sections: Partial<HealthSections>
}) {
  return (
    <ul className="grid gap-3 sm:grid-cols-2">
      {names.map((name) => {
        const section = sections[name]
        if (!section) return null
        return (
          <li key={name}>
            <Card size="sm">
              <CardHeader>
                <CardTitle>
                  <h2>{labels[name]}</h2>
                </CardTitle>
              </CardHeader>
              <CardContent className="text-sm">
                {section.complete
                  ? section.total +
                    (section.total === 1 ? " record" : " records")
                  : "Only shared records are visible"}
              </CardContent>
            </Card>
          </li>
        )
      })}
    </ul>
  )
}
