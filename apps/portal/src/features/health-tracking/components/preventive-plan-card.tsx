import type { PreventiveHealthPlan } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import {
  healthPlanDate,
  preventiveStatusLabel,
} from "../utils/health-plans-display"
import { DeclinePreventivePlanButton } from "./decline-preventive-plan-button"

const ShieldIcon = icons.shield

export function PreventivePlanCard({
  plan,
}: {
  readonly plan: PreventiveHealthPlan
}) {
  return (
    <Card
      size="sm"
      className="border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none"
    >
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
          <ShieldIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-3">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="break-words text-lg font-semibold leading-snug">
                {plan.title}
              </h2>
            </CardTitle>
            <Badge variant="secondary">
              {preventiveStatusLabel(plan.status)}
            </Badge>
          </div>
          <CardDescription>
            {plan.dueOn
              ? `Due ${healthPlanDate(plan.dueOn)}`
              : "No due date set."}
          </CardDescription>
          {plan.status === "due" ? (
            <DeclinePreventivePlanButton
              planId={plan.id}
              version={plan.version}
            />
          ) : null}
        </div>
      </CardHeader>
    </Card>
  )
}
