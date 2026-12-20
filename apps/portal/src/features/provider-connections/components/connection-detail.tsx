import { formatDateTime } from "@/components/common/format"
import { LoadError } from "@/components/common/load-error"
import { RecordDetails } from "@/components/common/record-details"
import { StatusBadge } from "@/components/common/status-badge"
import { getConnection } from "../api/get-connections"
import { ConnectionActions } from "./connection-actions"

/** One connection, with what the patient can do about it now. */
export async function ConnectionDetail({ id }: { readonly id: string }) {
  const outcome = await getConnection(id)
  if (outcome.status === "error") return <LoadError what="This connection" />
  const connection = outcome.value
  return (
    <RecordDetails
      title={connection.provider.name ?? "Provider"}
      fields={[
        {
          label: "Kind",
          value:
            connection.provider.kind === "professional"
              ? "Doctor"
              : "Hospital or clinic",
        },
        { label: "Status", value: <StatusBadge status={connection.status} /> },
        {
          label: "Asked by",
          value: connection.requestedBy === "patient" ? "You" : "The provider",
        },
        { label: "Asked on", value: formatDateTime(connection.requestedAt) },
        { label: "Answered on", value: formatDateTime(connection.respondedAt) },
        { label: "Ended on", value: formatDateTime(connection.endedAt) },
      ]}
    >
      <ConnectionActions connection={connection} />
    </RecordDetails>
  )
}
