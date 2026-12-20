import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@swastholink/ui/components/table"
import Link from "next/link"
import { SpecialtyCatalogEditor } from "./specialty-catalog-editor"
import {
  getGovernanceCatalog,
  type GovernanceCatalog,
} from "../api/get-governance-catalog"

export async function GovernanceCatalogList({
  kind,
  page,
  href,
}: {
  readonly kind: GovernanceCatalog
  readonly page: number
  readonly href: string
}) {
  let result
  try {
    result = await getGovernanceCatalog(kind, page)
  } catch {
    return (
      <Alert variant="destructive">
        <AlertDescription>
          The catalog could not be loaded with your current access.
        </AlertDescription>
      </Alert>
    )
  }
  const totalPages = Math.max(
    1,
    Math.ceil(result.meta.total / result.meta.perPage)
  )
  if (kind === "specialties") {
    return (
      <div className="space-y-4">
        <SpecialtyCatalogEditor initialEntries={result.data} />
        {page > 1 || totalPages > 1 ? (
          <nav
            className="flex flex-wrap items-center gap-3"
            aria-label="Catalog pages"
          >
            {page > 1 ? (
              <Link
                href={href + "?page=" + (page - 1)}
                className={buttonVariants({
                  size: "sm",
                  variant: "outline",
                  className: "rounded-full",
                })}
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
                className={buttonVariants({
                  size: "sm",
                  variant: "outline",
                  className: "rounded-full",
                })}
              >
                Next
              </Link>
            ) : null}
          </nav>
        ) : null}
      </div>
    )
  }
  return (
    <div className="space-y-4">
      {result.data.length > 0 ? (
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Name</TableHead>
              <TableHead>Code</TableHead>
              <TableHead>Status</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {result.data.map(({ id, name, code, status }) => (
              <TableRow key={id}>
                <TableCell className="font-medium">{name}</TableCell>
                <TableCell>{code}</TableCell>
                <TableCell>
                  <Badge
                    variant={status === "active" ? "default" : "secondary"}
                    className="capitalize"
                  >
                    {status}
                  </Badge>
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      ) : (
        <EmptyState
          icon="file-text"
          title="No catalog entries on this page"
          description="Existing catalog entries will appear here."
        />
      )}
      {page > 1 || totalPages > 1 ? (
        <nav
          className="flex flex-wrap items-center gap-3"
          aria-label="Catalog pages"
        >
          {page > 1 ? (
            <Link
              href={href + "?page=" + (page - 1)}
              className={buttonVariants({
                size: "sm",
                variant: "outline",
                className: "rounded-full",
              })}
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
              className={buttonVariants({
                size: "sm",
                variant: "outline",
                className: "rounded-full",
              })}
            >
              Next
            </Link>
          ) : null}
        </nav>
      ) : null}
    </div>
  )
}
