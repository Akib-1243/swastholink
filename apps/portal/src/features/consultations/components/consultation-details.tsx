import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { notFound } from "next/navigation"
import { getConsultation } from "../api/get-consultation"

const date = new Intl.DateTimeFormat("en-GB", {
  dateStyle: "medium",
  timeStyle: "short",
  timeZone: "Asia/Dhaka",
})

export async function ConsultationDetails({ id }: { readonly id: string }) {
  let consultation
  try {
    consultation = await getConsultation(id)
  } catch {
    return (
      <Alert variant="destructive">
        <AlertDescription>
          Consultation details could not be loaded.
        </AlertDescription>
      </Alert>
    )
  }
  if (!consultation) notFound()

  return (
    <Card className="border-border/70 bg-card/90 shadow-sm">
      <CardHeader>
        <CardTitle>
          <h2 className="text-lg font-semibold">Consultation summary</h2>
        </CardTitle>
      </CardHeader>
      <CardContent>
        <dl className="grid gap-3 sm:grid-cols-3">
          <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
            <dt className="text-sm text-muted-foreground">Type</dt>
            <dd className="capitalize">
              {consultation.modality.replaceAll("_", " ")}
            </dd>
          </div>
          <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
            <dt className="text-sm text-muted-foreground">Status</dt>
            <dd>
              <Badge variant="secondary" className="capitalize">
                {consultation.status.replaceAll("_", " ")}
              </Badge>
            </dd>
          </div>
          <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
            <dt className="text-sm text-muted-foreground">Recorded</dt>
            <dd>{date.format(new Date(consultation.createdAt))}</dd>
          </div>
        </dl>
      </CardContent>
    </Card>
  )
}
