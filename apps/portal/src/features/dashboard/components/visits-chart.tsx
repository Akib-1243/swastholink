import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { TrendChart } from "@swastholink/ui/components/trend-chart"
import type { PatientAppointment } from "@swastholink/contracts"
import { visitsByMonth } from "../utils/visits-by-month"

/** Visits per month over the last six months, from the patient's own past appointments. */
export function VisitsChart({
  appointments,
}: {
  readonly appointments: readonly PatientAppointment[] | null
}) {
  const data = appointments ? visitsByMonth(appointments) : null
  const total = data?.reduce((sum, point) => sum + (point.value ?? 0), 0)

  return (
    <Card className="h-full">
      <CardHeader>
        <CardTitle>Visits</CardTitle>
        <CardDescription>
          {data
            ? `${total} in the last six months`
            : "Your visit history could not be loaded right now."}
        </CardDescription>
      </CardHeader>
      {data ? (
        <CardContent>
          <TrendChart data={data} seriesLabel="Visits" />
        </CardContent>
      ) : null}
    </Card>
  )
}
