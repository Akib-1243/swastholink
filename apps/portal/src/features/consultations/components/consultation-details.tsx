import type { ReactNode } from "react"
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { notFound } from "next/navigation"
import { getConsultation } from "../api/get-consultation"

const date = new Intl.DateTimeFormat("en-GB", {
  dateStyle: "medium",
  timeStyle: "short",
  timeZone: "Asia/Dhaka",
})

function Fact({
  label,
  children,
}: {
  readonly label: string
  readonly children: ReactNode
}) {
  return (
    <div className="min-w-0 space-y-1 rounded-xl bg-muted/30 bg-muted/40 p-4">
      <dt className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
        {label}
      </dt>
      <dd className="font-medium break-words">{children}</dd>
    </div>
  )
}

export async function ConsultationDetails({ id }: { readonly id: string }) {
  let consultation
  try {
    consultation = await getConsultation(id)
  } catch {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Consultation details could not be loaded.</AlertTitle>
        <AlertDescription>
          Access may be restricted or the service may be unavailable.
        </AlertDescription>
      </Alert>
    )
  }
  if (!consultation) notFound()

  return (
    <Card>
      <CardHeader>
        <CardTitle>
          <h2 className="text-lg font-semibold">Consultation summary</h2>
        </CardTitle>
      </CardHeader>
      <CardContent>
        <dl className="grid gap-3 sm:grid-cols-3">
          <Fact label="Type">
            <span className="capitalize">
              {consultation.modality.replaceAll("_", " ")}
            </span>
          </Fact>
          <Fact label="Status">
            <Badge variant="secondary" className="capitalize">
              {consultation.status.replaceAll("_", " ")}
            </Badge>
          </Fact>
          <Fact label="Recorded">
            {date.format(new Date(consultation.createdAt))}
          </Fact>
        </dl>
      </CardContent>
    </Card>
  )
}
