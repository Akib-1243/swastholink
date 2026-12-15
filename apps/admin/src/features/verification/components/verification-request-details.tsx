import type { AccountVerificationRequest } from "@swastholink/contracts"
import { Detail } from "@/components/shared"
import { formatDate, readable } from "@/lib/format"
import { reasonLabel } from "../utils/format"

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
