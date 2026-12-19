import { Card, CardContent } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import { formatDateTime } from "@/components/common/format"
import { LoadError } from "@/components/common/load-error"
import { StatusBadge } from "@/components/common/status-badge"
import { getConsultationSession } from "../api/get-consultation-session"
import { JoinSessionButton } from "./join-session-button"

/** The video visit of a consultation: when it is, where it stands, and the way in. */
export async function ConsultationSession({
  consultationId,
}: {
  readonly consultationId: string
}) {
  const outcome = await getConsultationSession(consultationId)
  if (outcome.status === "error") return <LoadError what="This video session" />
  const { session } = outcome
  if (!session) {
    return (
      <Card>
        <EmptyState
          icon="video"
          title="No video session yet"
          description="The session appears here once your clinician sets up the video visit."
        />
      </Card>
    )
  }
  const open = session.status === "scheduled" || session.status === "live"
  return (
    <Card className="overflow-hidden">
      <div className="flex aspect-video max-h-80 items-center justify-center bg-gradient-to-br from-primary/15 via-primary/5 to-transparent">
        <icons.video className="size-16 text-primary/60" aria-hidden="true" />
      </div>
      <CardContent className="space-y-4 pt-6">
        <div className="flex flex-wrap items-center gap-3">
          <StatusBadge status={session.status} />
          <span className="text-sm text-muted-foreground">
            {formatDateTime(session.startsAt) ?? "Time not set"}
            {session.endsAt ? ` – ${formatDateTime(session.endsAt)}` : ""}
          </span>
        </div>
        <p className="text-sm text-muted-foreground">
          {session.recordingAllowed
            ? "This visit may be recorded, as you agreed."
            : "This visit is not recorded."}
        </p>
        {open ? <JoinSessionButton id={session.id} /> : null}
      </CardContent>
    </Card>
  )
}
