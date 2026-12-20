import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import {
  Timeline,
  type TimelineItem,
} from "@swastholink/ui/components/timeline"
import { icons } from "@swastholink/ui/icons"
import { formatDateTime } from "@/components/common/format"
import { LoadError } from "@/components/common/load-error"
import { RecordDetails } from "@/components/common/record-details"
import { StatusBadge } from "@/components/common/status-badge"
import { getResponseRequest } from "../api/get-response-request"

/** Where an emergency request stands, with the emergency number always in reach. */
export async function ResponseRequestDetail({ id }: { readonly id: string }) {
  const outcome = await getResponseRequest(id)
  return (
    <div className="space-y-6">
      <a
        href="tel:999"
        className={buttonVariants({ variant: "destructive", size: "lg" })}
      >
        <icons.phone aria-hidden="true" />
        Call 999 now if life is at risk
      </a>
      {outcome.status === "error" ? (
        <LoadError what="This emergency request" />
      ) : (
        <>
          <RequestProgress status={outcome.request.status} />
          <RecordDetails
            title={
              outcome.request.requestNumber
                ? `Request ${outcome.request.requestNumber}`
                : "Emergency request"
            }
            fields={[
              {
                label: "Status",
                value: <StatusBadge status={outcome.request.status} />,
              },
              {
                label: "Asked for help",
                value: formatDateTime(
                  outcome.request.requestedAt ?? outcome.request.createdAt
                ),
              },
              { label: "Where", value: outcome.request.locationText },
              { label: "What happened", value: outcome.request.situationText },
              {
                label: "Call-back number",
                value: outcome.request.callbackPhone,
              },
              {
                label: "Cancelled",
                value: formatDateTime(outcome.request.cancelledAt),
              },
            ]}
          />
        </>
      )}
    </div>
  )
}

const steps = [
  {
    key: "submitted",
    title: "Request sent",
    description: "Your request reached the response team.",
  },
  {
    key: "accepted",
    title: "Team is on it",
    description: "Someone has taken your request and may call you back.",
  },
  {
    key: "dispatched",
    title: "Help is on the way",
    description: "A responder has been sent to you.",
  },
  {
    key: "completed",
    title: "Done",
    description: "The team has closed this request.",
  },
] as const

/** Which step the request has reached, so the person knows help is moving. */
function RequestProgress({ status }: { readonly status: string }) {
  const stopped = status === "declined" || status === "cancelled"
  const reached = steps.findIndex((step) => step.key === status)
  const items: TimelineItem[] = steps.map((step, index) => ({
    id: step.key,
    title: step.title,
    description: step.description,
    tone: stopped
      ? "muted"
      : index < reached
        ? "done"
        : index === reached
          ? "default"
          : "muted",
  }))
  return (
    <Card>
      <CardHeader>
        <CardTitle>
          {stopped
            ? status === "declined"
              ? "The team could not take this request"
              : "You cancelled this request"
            : "Where your request is"}
        </CardTitle>
      </CardHeader>
      <CardContent>
        <Timeline label="Request progress" items={items} />
      </CardContent>
    </Card>
  )
}
