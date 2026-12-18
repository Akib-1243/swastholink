import type { PreventiveHealthPlan } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import {
  healthPlanDate,
  preventiveStatusLabel,
} from "../utils/health-plans-display"
import { DeclinePreventivePlanButton } from "./decline-preventive-plan-button"

export function PreventivePlanCard({
  plan,
}: {
  readonly plan: PreventiveHealthPlan
}) {
  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">{plan.title}</h2>
          </CardTitle>
          <Badge variant="secondary">{preventiveStatusLabel(plan.status)}</Badge>
        </div>
        <CardDescription>
          {plan.dueOn
            ? `Due ${healthPlanDate(plan.dueOn)}`
            : "No due date set."}
        </CardDescription>
        {plan.status === "due" ? (
          <DeclinePreventivePlanButton planId={plan.id} version={plan.version} />
        ) : null}
      </CardHeader>
    </Card>
  )
}
