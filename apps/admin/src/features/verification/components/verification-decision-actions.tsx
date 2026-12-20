import {
  verificationRejectionReasonLabels,
  type VerificationRejectionReason,
} from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import type { FormEvent } from "react"

export function VerificationDecisionActions({
  disabled,
  onApprove,
  onReject,
}: {
  readonly disabled: boolean
  readonly onApprove: () => void
  readonly onReject: (reason: VerificationRejectionReason) => void
}) {
  function handleReject(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    onReject(
      new FormData(event.currentTarget).get(
        "reason"
      ) as VerificationRejectionReason
    )
  }

  return (
    <>
      <Button
        size="xs"
        className="rounded-full"
        disabled={disabled}
        onClick={onApprove}
      >
        Approve
      </Button>
      <form className="flex items-center gap-2" onSubmit={handleReject}>
        <NativeSelect name="reason" size="sm" aria-label="Rejection reason">
          {Object.entries(verificationRejectionReasonLabels).map(
            ([code, label]) => (
              <NativeSelectOption key={code} value={code}>
                {label}
              </NativeSelectOption>
            )
          )}
        </NativeSelect>
        <Button
          type="submit"
          size="xs"
          variant="destructive"
          className="rounded-full"
          disabled={disabled}
        >
          Reject
        </Button>
      </form>
    </>
  )
}
