import type { ClinicalRecordKind } from "@swastholink/contracts"
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import {
  Pagination,
  PaginationContent,
  PaginationItem,
} from "@swastholink/ui/components/pagination"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { getHealthGraph } from "../api/get-health-graph"
import {
  buildHealthGraphHref,
  graphNodeLabel,
  graphNodeLinks,
  graphNodeTypeLabel,
} from "../utils/graph-display"

export async function HealthGraphList({
  recordKind,
  page,
}: {
  readonly recordKind?: ClinicalRecordKind
  readonly page: number
}) {
  const outcome = await getHealthGraph({ recordKind, page })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your health graph could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={buildHealthGraphHref({ recordKind, page })}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { nodes, edges, meta } = outcome.result

  if (nodes.length === 0) {
    if (page > 1) {
      return (
        <EmptyState
          icon="network"
          title="Nothing on this page"
          description="There are no graph nodes at this page number."
          action={
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={buildHealthGraphHref({ recordKind })}
            >
              Return to first page
            </Link>
          }
        />
      )
    }

    return (
      <EmptyState
        icon="network"
        title="Your health graph is empty"
        description="Records and the people who entered them join up here as they are added."
      />
    )
  }

  const rows = graphNodeLinks(outcome.result)
  const totalPages = Math.max(1, Math.ceil(meta.total / meta.perPage))
  const PreviousIcon = icons["chevron-left"]
  const NextIcon = icons["chevron-right"]

  return (
    <div className="space-y-4">
      <p className="text-sm text-muted-foreground">
        {nodes.length} {nodes.length === 1 ? "node" : "nodes"} and{" "}
        {edges.length} {edges.length === 1 ? "link" : "links"} on this page.{" "}
        {meta.total} in total.
      </p>

      <ul className="space-y-3">
        {rows.map(({ node, links }) => (
          <li key={node.id}>
            <Card size="sm">
              <CardHeader>
                <div className="flex flex-wrap items-center gap-2">
                  <CardTitle>
                    <h2 className="break-words">{graphNodeLabel(node)}</h2>
                  </CardTitle>
                  <Badge variant="outline">
                    {graphNodeTypeLabel(node.type)}
                  </Badge>
                </div>
                {node.eventAt ? (
                  <CardDescription>
                    {new Date(node.eventAt).toLocaleDateString("en-GB", {
                      dateStyle: "medium",
                      timeZone: "Asia/Dhaka",
                    })}
                  </CardDescription>
                ) : null}
                {links.length > 0 ? (
                  <ul className="space-y-1 text-sm text-muted-foreground">
                    {links.map((link) => (
                      <li
                        key={`${link.direction}-${link.node.id}`}
                        className="break-words"
                      >
                        {link.direction === "from" ? (
                          <>
                            <span className="text-foreground">
                              {graphNodeLabel(link.node)}
                            </span>{" "}
                            <Badge variant="outline">
                              {graphNodeTypeLabel(link.node.type)}
                            </Badge>{" "}
                            {link.edgeLabel}{" "}
                            <span className="text-foreground">
                              {graphNodeLabel(node)}
                            </span>
                          </>
                        ) : (
                          <>
                            {link.edgeLabel}{" "}
                            <span className="text-foreground">
                              {graphNodeLabel(link.node)}
                            </span>{" "}
                            <Badge variant="outline">
                              {graphNodeTypeLabel(link.node.type)}
                            </Badge>
                          </>
                        )}
                      </li>
                    ))}
                  </ul>
                ) : null}
              </CardHeader>
            </Card>
          </li>
        ))}
      </ul>

      {totalPages > 1 ? (
        <Pagination>
          <PaginationContent>
            {meta.page > 1 ? (
              <PaginationItem>
                <Link
                  href={buildHealthGraphHref({
                    recordKind,
                    page: meta.page - 1,
                  })}
                  aria-label="Go to previous page"
                  className={cn(
                    buttonVariants({ variant: "outline", size: "sm" }),
                    "min-h-11 sm:min-h-8"
                  )}
                >
                  <PreviousIcon aria-hidden="true" />
                  <span>Previous</span>
                </Link>
              </PaginationItem>
            ) : null}

            <PaginationItem>
              <span className="px-3 text-sm text-muted-foreground">
                Page {meta.page} of {totalPages}
              </span>
            </PaginationItem>

            {meta.page < totalPages ? (
              <PaginationItem>
                <Link
                  href={buildHealthGraphHref({
                    recordKind,
                    page: meta.page + 1,
                  })}
                  aria-label="Go to next page"
                  className={cn(
                    buttonVariants({ variant: "outline", size: "sm" }),
                    "min-h-11 sm:min-h-8"
                  )}
                >
                  <span>Next</span>
                  <NextIcon aria-hidden="true" />
                </Link>
              </PaginationItem>
            ) : null}
          </PaginationContent>
        </Pagination>
      ) : null}
    </div>
  )
}
