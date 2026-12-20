import "server-only"

import { isValidIdentifier } from "@swastholink/contracts"
import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardHeader, CardTitle } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import Link from "next/link"
import { notFound } from "next/navigation"
import {
  getWorkspaceClinicalRows,
  type WorkspaceClinicalList,
} from "../api/get-workspace-clinical-rows"

const date = new Intl.DateTimeFormat("en-GB", {
  dateStyle: "medium",
  timeZone: "Asia/Dhaka",
})

export async function WorkspaceClinicalRecords({
  kind,
  workspaceId,
  patientId,
  href,
  page,
}: {
  readonly kind: WorkspaceClinicalList
  readonly workspaceId: string
  readonly patientId?: string
  readonly href: string
  readonly page: number
}) {
  if (
    !isValidIdentifier(workspaceId) ||
    (patientId && !isValidIdentifier(patientId))
  )
    notFound()
  let result
  try {
    result = await getWorkspaceClinicalRows(kind, workspaceId, page, patientId)
  } catch {
    return (
      <Alert variant="destructive">
        <AlertDescription>
          The records could not be loaded for this workspace.
        </AlertDescription>
      </Alert>
    )
  }
  const rows = result.rows.filter(
    ({ record }) =>
      record.workspace.id === workspaceId &&
      (!patientId || record.patientId === patientId)
  )
  const totalPages = Math.max(
    1,
    Math.ceil(result.meta.total / result.meta.perPage)
  )
  return (
    <div className="space-y-4">
      {rows.length === 0 ? (
        <EmptyState
          icon="file-text"
          title="No visible records on this page"
          description="Results follow your workspace and record access."
        />
      ) : (
        <ul className="grid gap-3 md:grid-cols-2">
          {rows.map(({ record, title, status }) => (
            <li key={record.id}>
              <Card className="rounded-3xl">
                <CardHeader>
                  <CardTitle>
                    <h2>{title}</h2>
                  </CardTitle>
                  <p className="text-sm text-muted-foreground">
                    Recorded {date.format(new Date(record.recordedAt))}
                  </p>
                  <div className="flex flex-wrap gap-2">
                    <Badge
                      variant={
                        record.status === "entered_in_error"
                          ? "destructive"
                          : "secondary"
                      }
                      className="capitalize"
                    >
                      {record.status.replaceAll("_", " ")}
                    </Badge>
                    {status && record.status !== "entered_in_error" ? (
                      <Badge variant="outline" className="capitalize">
                        {status.replaceAll("_", " ")}
                      </Badge>
                    ) : null}
                  </div>
                </CardHeader>
              </Card>
            </li>
          ))}
        </ul>
      )}
      {page > 1 || totalPages > 1 ? (
        <nav
          className="flex flex-wrap items-center gap-3"
          aria-label="Clinical record pages"
        >
          {page > 1 ? (
            <Link
              href={href + "?page=" + (page - 1)}
              className={buttonVariants({ size: "sm", variant: "outline" })}
            >
              Previous
            </Link>
          ) : null}
          <span className="text-sm text-muted-foreground">
            Page {page} of {totalPages}
          </span>
          {page < totalPages ? (
            <Link
              href={href + "?page=" + (page + 1)}
              className={buttonVariants({ size: "sm", variant: "outline" })}
            >
              Next
            </Link>
          ) : null}
        </nav>
      ) : null}
    </div>
  )
}
