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
import { routes } from "@/config/routes"
import { getRecordShares } from "../api/get-record-shares"
import {
  formatShareDate,
  isShareLive,
  shareStatusBadge,
  shareStatusLabels,
} from "../utils/sharing-display"
import { RevokeShareButton } from "./revoke-share-button"

export async function RecordShareList({ page }: { readonly page: number }) {
  const outcome = await getRecordShares({ page })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your shared links could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.share.index}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { data, meta } = outcome.result

  if (data.length === 0) {
    if (page > 1) {
      return (
        <EmptyState
          icon="link"
          title="Nothing on this page"
          description="There are no shared links at this page number."
          action={
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={routes.share.index}
            >
              Return to first page
            </Link>
          }
        />
      )
    }

    return (
      <EmptyState
        icon="link"
        title="No shared links"
        description="Give a clinician access to specific records and the link you share with them appears here."
      />
    )
  }

  const totalPages = Math.max(1, Math.ceil(meta.total / meta.perPage))
  const PreviousIcon = icons["chevron-left"]
  const NextIcon = icons["chevron-right"]

  return (
    <div className="space-y-4">
      <ul className="space-y-3">
        {data.map((share) => {
          const recipientName =
            share.recipient?.name ?? "An unnamed provider"
          const live = isShareLive(share.status, share.expiresAt)

          return (
            <li key={share.id}>
              <Card
                size="sm"
                className="border-border/70 bg-card/90 shadow-sm"
              >
                <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
                  <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <icons.link className="size-5" aria-hidden="true" />
                  </span>
                  <div className="min-w-0 space-y-3">
                    <div className="flex flex-wrap items-center gap-2">
                      <CardTitle>
                        <h2 className="break-words text-lg font-semibold leading-snug">
                          {recipientName}
                        </h2>
                      </CardTitle>
                      <Badge variant={shareStatusBadge[share.status]}>
                        {shareStatusLabels[share.status]}
                      </Badge>
                    </div>
                    <CardDescription>
                      {share.recordIds.length}{" "}
                      {share.recordIds.length === 1 ? "record" : "records"} ·
                      expires {formatShareDate(share.expiresAt)}
                    </CardDescription>
                    {live ? (
                      <RevokeShareButton shareId={share.id} />
                    ) : null}
                  </div>
                </CardHeader>
              </Card>
            </li>
          )
        })}
      </ul>

      {totalPages > 1 ? (
        <Pagination>
          <PaginationContent>
            {meta.page > 1 ? (
              <PaginationItem>
                <Link
                  href={`${routes.share.index}?page=${meta.page - 1}`}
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
                  href={`${routes.share.index}?page=${meta.page + 1}`}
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
