import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import Link from "next/link"
import { routes } from "@/config/routes"
import type { Prescription } from "../types/prescription"
import {
  prescriptionAuthor,
  prescriptionDate,
  prescriptionStatusLabel,
} from "../utils/prescription-display"

export function PrescriptionCard({
  prescription,
}: {
  readonly prescription: Prescription
}) {
  const author = prescriptionAuthor(prescription)

  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">{prescription.medication}</h2>
          </CardTitle>
          <Badge variant={prescription.cancelled ? "outline" : "default"}>
            {prescriptionStatusLabel(prescription.cancelled)}
          </Badge>
        </div>
        <CardDescription>{prescription.instructions}</CardDescription>
        {prescription.encounterId ? (
          <p className="text-sm">
            <Link
              className="font-medium text-primary hover:underline"
              href={routes.health.visit(prescription.encounterId)}
            >
              View visit
            </Link>
          </p>
        ) : null}
        <dl className="mt-2 space-y-1 text-sm text-muted-foreground">
          <div className="flex flex-wrap gap-x-2">
            <dt className="font-medium text-foreground">Prescribed</dt>
            <dd>{prescriptionDate(prescription.record.eventAt)}</dd>
          </div>
          {author ? (
            <div className="flex flex-wrap gap-x-2">
              <dt className="font-medium text-foreground">Prescriber</dt>
              <dd>{author}</dd>
            </div>
          ) : null}
        </dl>
      </CardHeader>
    </Card>
  )
}
