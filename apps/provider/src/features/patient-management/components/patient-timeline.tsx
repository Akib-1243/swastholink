import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Checkbox } from "@swastholink/ui/components/checkbox"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Label } from "@swastholink/ui/components/label"

const eventTypes = [
  "Clinical encounters",
  "Prescriptions",
  "Diagnostics",
  "Profile updates",
  "Access events",
]

export function PatientTimeline() {
  return (
    <div className="grid items-start gap-6 lg:grid-cols-[1fr_16rem]">
      <Card className="rounded-3xl">
        <CardContent>
          <EmptyState
            icon="clock"
            title="No events to show"
            description="Visits, prescriptions, test results and record changes will be listed here by date."
          />
        </CardContent>
      </Card>
      <Card className="rounded-3xl max-lg:order-first">
        <CardHeader>
          <CardTitle>
            <h2>Event types</h2>
          </CardTitle>
        </CardHeader>
        <CardContent>
          {eventTypes.map((type) => (
            <Label key={type} className="font-normal">
              <Checkbox defaultChecked />
              {type}
            </Label>
          ))}
        </CardContent>
      </Card>
    </div>
  )
}
