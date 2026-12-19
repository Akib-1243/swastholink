import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"

export function PatientSearchResults() {
  return (
    <Card className="rounded-3xl">
      <CardHeader>
        <CardTitle>
          <h2>Search results</h2>
        </CardTitle>
      </CardHeader>
      <CardContent>
        <EmptyState
          icon="search"
          title="No search yet"
          description="Matching patient records will be listed here."
        />
      </CardContent>
    </Card>
  )
}
