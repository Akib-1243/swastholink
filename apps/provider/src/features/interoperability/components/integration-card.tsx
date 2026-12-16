import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardAction,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { IntegrationType } from "../types/integration-type"

/** Summary card for one external system category in the integration directory. */
export function IntegrationCard({
  type,
  onSelect,
}: {
  readonly type: IntegrationType
  readonly onSelect: (type: IntegrationType) => void
}) {
  return (
    <Card size="sm" className="h-full">
      <CardHeader>
        <CardTitle>{type.name}</CardTitle>
        <CardDescription>{type.description}</CardDescription>
        <CardAction>
          <Badge variant="secondary">{type.category}</Badge>
        </CardAction>
      </CardHeader>
      <CardFooter className="mt-auto">
        <Button
          variant="outline"
          size="sm"
          aria-label={`View details of ${type.name}`}
          onClick={() => onSelect(type)}
        >
          View details
        </Button>
      </CardFooter>
    </Card>
  )
}
