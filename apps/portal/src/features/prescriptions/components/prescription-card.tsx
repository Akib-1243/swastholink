import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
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
    <Card
      size="sm"
      className="border border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none"
    >
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
          <icons.pill className="size-5" aria-hidden="true" />
        </span>

        <div className="min-w-0 space-y-3">
          <div className="flex flex-wrap items-start justify-between gap-2">
            <CardTitle>
              <h2 className="break-words text-lg font-semibold leading-snug">
                {prescription.medication}
              </h2>
            </CardTitle>
            <Badge variant={prescription.cancelled ? "outline" : "default"}>
              {prescriptionStatusLabel(prescription.cancelled)}
            </Badge>
          </div>

          <CardDescription className="break-words">
            {prescription.instructions}
          </CardDescription>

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
        </div>
      </CardHeader>

      <CardContent className="border-t border-border/70 pt-4">
        <dl className="grid gap-3 sm:grid-cols-2">
          <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
            <dt className="text-sm text-muted-foreground">Prescribed</dt>
            <dd className="break-words font-medium">
              {prescriptionDate(prescription.record.eventAt)}
            </dd>
          </div>

          {author ? (
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-sm text-muted-foreground">Prescriber</dt>
              <dd className="break-words font-medium">{author}</dd>
            </div>
          ) : null}
        </dl>
      </CardContent>
    </Card>
  )
}
