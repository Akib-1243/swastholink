import type { AccountVerificationRequest } from "@swastholink/contracts"
import { formatDate, readable, reasonLabel } from "../utils/format"

export function VerificationRequestDetails({
  request,
}: {
  readonly request: AccountVerificationRequest
}) {
  const { credential } = request
  return (
    <dl className="grid gap-3 text-sm sm:grid-cols-3">
      {credential ? (
        <>
          <Detail label="Issuer" value={credential.issuer} />
          <Detail
            label="Credential type"
            value={readable(credential.credentialType)}
          />
          <Detail label="Identifier" value={credential.identifier} />
        </>
      ) : null}
      <Detail label="Submitted" value={formatDate(request.createdAt)} />
      {request.decisionAt ? (
        <Detail label="Decided" value={formatDate(request.decisionAt)} />
      ) : null}
      {request.status === "rejected" && request.reasonCode ? (
        <Detail
          label="Rejection reason"
          value={reasonLabel(request.reasonCode)}
        />
      ) : null}
      <Detail label="Request ID" value={request.id} />
    </dl>
  )
}

function Detail({
  label,
  value,
}: {
  readonly label: string
  readonly value: string
}) {
  return (
    <div>
      <dt className="text-muted-foreground">{label}</dt>
      <dd className="break-words">{value}</dd>
    </div>
  )
}
