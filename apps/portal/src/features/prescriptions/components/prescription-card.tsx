import type { ReactNode } from "react"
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

function Fact({
  label,
  children,
}: {
  readonly label: string
  readonly children: ReactNode
}) {
  return (
    <div className="min-w-0 space-y-1 rounded-xl border border-border bg-muted/30 p-4">
      <dt className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
        {label}
      </dt>
      <dd className="font-medium break-words">{children}</dd>
    </div>
  )
}

export function PrescriptionCard({
  prescription,
}: {
  readonly prescription: Prescription
}) {
  const author = prescriptionAuthor(prescription)
  const ArrowUpRight = icons["arrow-up-right"]

  return (
    <Card className="ui-feedback">
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
          <icons.pill className="size-5" aria-hidden="true" />
        </span>

        <div className="min-w-0 space-y-2">
          <div className="flex flex-wrap items-start justify-between gap-2">
            <CardTitle>
              <h2 className="text-lg leading-snug font-semibold break-words">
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
                className="inline-flex items-center gap-1 font-medium text-primary hover:underline"
                href={routes.health.visit(prescription.encounterId)}
              >
                View visit
                <ArrowUpRight className="size-4" aria-hidden="true" />
              </Link>
            </p>
          ) : null}
        </div>
      </CardHeader>

      <CardContent className="pt-4">
        <dl className="grid gap-3 sm:grid-cols-2">
          <Fact label="Prescribed">
            {prescriptionDate(prescription.record.eventAt)}
          </Fact>
          {author ? <Fact label="Prescriber">{author}</Fact> : null}
        </dl>
      </CardContent>
    </Card>
  )
}
