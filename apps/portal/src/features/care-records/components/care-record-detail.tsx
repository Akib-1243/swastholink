import { LoadError } from "@/components/common/load-error"
import { RecordDetails } from "@/components/common/record-details"
import { getCareRecord } from "../api/get-care-records"
import type { CareRecordKind } from "../types/care-record"
import { careRecordViews } from "./care-record-views"

/** One record, when the patient may read it. */
export async function CareRecordDetail({
  kind,
  id,
}: {
  readonly kind: CareRecordKind
  readonly id: string
}) {
  const view = careRecordViews[kind]
  const outcome = await getCareRecord(kind, id)
  if (outcome.status === "error") {
    return <LoadError what={`This ${view.title.toLowerCase()}`} />
  }
  return (
    <RecordDetails
      title={view.name(outcome.record)}
      fields={view.fields(outcome.record)}
    />
  )
}
