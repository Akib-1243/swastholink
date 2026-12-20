import { formatDateTime } from "@/components/common/format"
import { LoadError } from "@/components/common/load-error"
import { PagePager } from "@/components/common/page-pager"
import { RecordTable } from "@/components/common/record-table"
import { StatusBadge } from "@/components/common/status-badge"
import { routes } from "@/config/routes"
import { getTelehealthSessions } from "../api/get-catalog"

/** The patient's own video sessions. Joining happens from the consultation. */
export async function TelehealthSessions({ page }: { readonly page: number }) {
  const outcome = await getTelehealthSessions(page)
  if (outcome.status === "error")
    return <LoadError what="Your video sessions" />
  return (
    <div className="space-y-4">
      <RecordTable
        label="Video sessions"
        rows={outcome.result.data}
        href={(row) => routes.consultations.session(row.consultationId)}
        columns={[
          {
            header: "Session",
            cell: (row) => formatDateTime(row.startsAt) ?? "Time not set",
          },
          {
            header: "Status",
            cell: (row) => <StatusBadge status={row.status} />,
          },
          { header: "Ends", cell: (row) => formatDateTime(row.endsAt) ?? "—" },
          {
            header: "Recording",
            cell: (row) => (row.recordingAllowed ? "Allowed" : "Off"),
          },
        ]}
        empty={{
          icon: "video",
          title: "No video sessions yet",
          description:
            "Book a video consultation and the session will appear here.",
        }}
      />
      <PagePager
        basePath={routes.healthcare.telemedicine}
        meta={outcome.result.meta}
      />
    </div>
  )
}
