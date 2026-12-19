import { LoadError } from "@/components/common/load-error"
import { PagePager } from "@/components/common/page-pager"
import { RecordTable } from "@/components/common/record-table"
import { getCareRecords } from "../api/get-care-records"
import type { CareRecordKind } from "../types/care-record"
import { careRecordViews } from "./care-record-views"

/** One page of the patient's own records of one kind. */
export async function CareRecordList({
  kind,
  page,
  basePath,
  detailPath,
}: {
  readonly kind: CareRecordKind
  readonly page: number
  readonly basePath: string
  readonly detailPath?: (id: string) => string
}) {
  const view = careRecordViews[kind]
  const outcome = await getCareRecords(kind, page)
  if (outcome.status === "error") {
    return <LoadError what={`Your ${view.title.toLowerCase()} records`} />
  }
  return (
    <div className="space-y-4">
      <RecordTable
        label={view.title}
        rows={outcome.result.data}
        columns={view.columns}
        href={detailPath ? (row) => detailPath(row.id) : undefined}
        empty={view.empty}
      />
      <PagePager basePath={basePath} meta={outcome.result.meta} />
    </div>
  )
}
