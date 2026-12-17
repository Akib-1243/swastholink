import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { Consultation } from "@swastholink/contracts"
import {
  consultationModalityLabel,
  consultationTime,
} from "../utils/consultation-display"

export function ConsultationCard({
  consultation,
}: {
  readonly consultation: Consultation
}) {
  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">
              {consultationModalityLabel(consultation.modality)}
            </h2>
          </CardTitle>
          <Badge variant="secondary">{consultation.statusLabel}</Badge>
        </div>
        <CardDescription>{consultationTime(consultation.startsAt)}</CardDescription>
        {consultation.professional ? (
          <p className="text-sm text-muted-foreground">
            Seen by {consultation.professional.name}
          </p>
        ) : null}
        {consultation.summary ? (
          <p className="text-sm text-foreground">{consultation.summary}</p>
        ) : null}
      </CardHeader>
    </Card>
  )
}
