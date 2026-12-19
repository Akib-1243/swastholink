import {
  verificationRejectionReasonLabels,
  type AccountVerificationRequest,
  type VerificationRejectionReason,
} from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ResubmitVerificationForm } from "./resubmit-verification-form"

function statusVariant(status: AccountVerificationRequest["status"]) {
  if (status === "approved") return "default"
  return status === "rejected" ? "destructive" : "secondary"
}

export function VerificationCard({
  request,
  canResubmit,
  onResubmitted,
}: {
  readonly request: AccountVerificationRequest
  readonly canResubmit: boolean
  readonly onResubmitted: () => void
}) {
  return (
    <Card className="ui-feedback rounded-3xl transition duration-300 motion-reduce:transition-none hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/10">
      <CardHeader className="flex flex-row items-center justify-between gap-2">
        <div>
          <CardTitle className="text-base">{request.subjectName}</CardTitle>
          <CardDescription>
            <span className="capitalize">{request.subjectType}</span>{" "}
            verification
            {request.credential
              ? ` · ${request.credential.issuer} ${request.credential.identifier}`
              : ""}
          </CardDescription>
        </div>
        <Badge variant={statusVariant(request.status)} className="capitalize">
          {request.status === "submitted" ? "Pending review" : request.status}
        </Badge>
      </CardHeader>
      {request.status === "rejected" ? (
        <CardContent className="space-y-4 text-sm">
          <p className="text-muted-foreground">
            Reason:{" "}
            {verificationRejectionReasonLabels[
              request.reasonCode as VerificationRejectionReason
            ] ?? "Not given"}
          </p>
          {canResubmit ? (
            <details>
              <summary className="cursor-pointer font-medium">
                Submit again
              </summary>
              <div className="mt-4">
                <ResubmitVerificationForm
                  request={request}
                  onSubmitted={onResubmitted}
                />
              </div>
            </details>
          ) : null}
        </CardContent>
      ) : null}
    </Card>
  )
}
