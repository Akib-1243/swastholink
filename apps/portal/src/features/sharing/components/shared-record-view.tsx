import type { HealthRecord } from "@swastholink/contracts"
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import { openRecordShare } from "../api/open-record-share"

const purposeLabels = {
  treatment: "Treatment",
  care_review: "Care review",
  second_opinion: "Second opinion",
} as const

const kindLabels = {
  encounter: "Encounter",
  clinical_note: "Clinical note",
  diagnosis: "Diagnosis",
  allergy: "Allergy",
  observation: "Observation",
  diagnostic_report: "Diagnostic report",
  prescription: "Prescription",
  referral: "Referral",
  medication_reconciliation: "Medicine review",
  condition: "Condition",
  procedure: "Procedure",
  immunization: "Immunization",
  care_plan: "Care plan",
} as const

const FileTextIcon = icons["file-text"]

function entryTitle(entry: HealthRecord): string {
  const content = entry.content
  if (content === null) {
    return kindLabels[entry.record.recordKind]
  }
  if ("display" in content && typeof content.display === "string") {
    return content.display
  }
  if ("substance" in content && typeof content.substance === "string") {
    return content.substance
  }
  if ("encounterType" in content) {
    return content.encounterType.replaceAll("_", " ")
  }
  return kindLabels[entry.record.recordKind]
}

export async function SharedRecordView({
  token,
}: {
  readonly token: string
}) {
  const outcome = await openRecordShare(token)

  if (outcome.status === "not_found") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This shared record is not available</AlertTitle>
        <AlertDescription>
          The link may have expired, been withdrawn, or never existed. Ask the
          patient for a new one.
        </AlertDescription>
      </Alert>
    )
  }

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This shared record could not be opened</AlertTitle>
        <AlertDescription>
          Sign in as the provider the patient named, or try again later.
        </AlertDescription>
      </Alert>
    )
  }

  const { patient, purpose, expiresAt, records } = outcome.result

  return (
    <div className="space-y-6">
      <Card className="border-border/70 bg-card/90 shadow-sm">
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
            <icons.shield className="size-5" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-2">
            <CardTitle>
              <h2 className="break-words text-xl font-semibold">
                {patient.displayName}
              </h2>
            </CardTitle>
            <CardDescription>
              Shared for {purposeLabels[purpose]} · expires{" "}
              {new Date(expiresAt).toLocaleDateString("en-GB", {
                dateStyle: "medium",
                timeZone: "Asia/Dhaka",
              })}
            </CardDescription>
          </div>
        </CardHeader>
      </Card>

      {records.length === 0 ? (
        <EmptyState
          icon="file-text"
          title="No records were shared"
          description="The patient shared a link, but no records were attached to it."
        />
      ) : (
        <ul className="space-y-3">
          {records.map((record) => (
            <li key={record.record.id}>
              <Card
                size="sm"
                className="border-border/70 bg-card/90 shadow-sm"
              >
                <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
                  <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <FileTextIcon className="size-5" aria-hidden="true" />
                  </span>
                  <div className="min-w-0 space-y-2">
                    <div className="flex flex-wrap items-center gap-2">
                      <CardTitle>
                        <h3 className="break-words text-lg font-semibold leading-snug">
                          {entryTitle(record)}
                        </h3>
                      </CardTitle>
                      <Badge variant="outline">
                        {kindLabels[record.record.recordKind]}
                      </Badge>
                    </div>
                    <CardDescription>
                      {new Date(record.record.eventAt).toLocaleDateString(
                        "en-GB",
                        {
                          dateStyle: "medium",
                          timeZone: "Asia/Dhaka",
                        }
                      )}
                    </CardDescription>
                  </div>
                </CardHeader>
              </Card>
            </li>
          ))}
        </ul>
      )}
    </div>
  )
}
