import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { reviewStatuses, statusLabels } from "../utils/review-status"
import type { ReviewStatus } from "../types/verification-review"

export function VerificationStatusFilter({
  value,
  onChange,
}: {
  readonly value: ReviewStatus | undefined
  readonly onChange: (status: ReviewStatus | undefined) => void
}) {
  return (
    <label className="flex items-center gap-2 text-sm">
      Status
      <NativeSelect
        size="sm"
        className="rounded-full bg-muted/60 shadow-sm shadow-foreground/5"
        value={value ?? ""}
        onChange={(event) =>
          onChange(
            reviewStatuses.find((status) => status === event.target.value)
          )
        }
      >
        <NativeSelectOption value="">All</NativeSelectOption>
        {reviewStatuses.map((status) => (
          <NativeSelectOption key={status} value={status}>
            {statusLabels[status]}
          </NativeSelectOption>
        ))}
      </NativeSelect>
    </label>
  )
}
