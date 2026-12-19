import type { ConsentStatus } from "@swastholink/contracts"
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
import { getConsents } from "../api/get-consents"
import {
  consentActionLabels,
  consentPurposeLabels,
  consentStatusBadge,
  consentStatusLabels,
  formatConsentDate,
  isConsentLive,
} from "../utils/consent-display"
import { EncounterWriteConsentManager } from "./encounter-write-consent-manager"
import { RevokeConsentButton } from "./revoke-consent-button"

function buildConsentHref(params: {
  status?: ConsentStatus
  page?: number
}): string {
  const search = new URLSearchParams()
  if (params.status) {
    search.set("status", params.status)
  }
  if (params.page && params.page > 1) {
    search.set("page", String(params.page))
  }
  const query = search.toString()
  return query ? `${routes.settings.consent}?${query}` : routes.settings.consent
}

export async function ConsentList({
  status,
  page,
}: {
  readonly status?: ConsentStatus
  readonly page: number
}) {
  const outcome = await getConsents({ status, page })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your consents could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={buildConsentHref({ status, page })}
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
          icon="shield"
          title="Nothing on this page"
          description="There are no consents at this page number."
          action={
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={buildConsentHref({ status })}
            >
              Return to first page
            </Link>
          }
        />
      )
    }

    return (
      <EmptyState
        icon="shield"
        title="No consents yet"
        description="When a clinician asks for access to your records, the request appears here for your answer."
      />
    )
  }

  const totalPages = Math.max(1, Math.ceil(meta.total / meta.perPage))
  const PreviousIcon = icons["chevron-left"]
  const NextIcon = icons["chevron-right"]

  return (
    <div className="space-y-4">
      <ul className="space-y-3">
        {data.map((consent) => {
          const live = isConsentLive(consent.status, consent.validUntil)
          const recipientName = consent.recipient.name ?? "An unnamed provider"
          const canAddEncounterWrite =
            live &&
            consent.purpose === "treatment" &&
            consent.recipient.kind === "workspace" &&
            consent.recipient.id !== null &&
            consent.scopes.length > 0 &&
            consent.scopes.every(
              (scope) =>
                scope.action === "read" &&
                (scope.recordKind !== null || scope.recordId !== null)
            )

          return (
            <li key={consent.id}>
              <Card size="sm">
                <CardHeader>
                  <div className="flex flex-wrap items-center gap-2">
                    <CardTitle>
                      <h2 className="break-words">{recipientName}</h2>
                    </CardTitle>
                    <Badge variant={consentStatusBadge[consent.status]}>
                      {consentStatusLabels[consent.status]}
                    </Badge>
                  </div>
                  <CardDescription>
                    {consentPurposeLabels[consent.purpose]} · until{" "}
                    {formatConsentDate(consent.validUntil)}
                  </CardDescription>
                  {consent.scopes.length > 0 ? (
                    <p className="text-sm text-muted-foreground">
                      Allows:{" "}
                      {consent.scopes
                        .map((scope) => consentActionLabels[scope.action])
                        .filter(
                          (value, index, all) => all.indexOf(value) === index
                        )
                        .join(", ")}
                    </p>
                  ) : null}
                  {live ? (
                    canAddEncounterWrite ? (
                      <EncounterWriteConsentManager consent={consent} />
                    ) : (
                      <RevokeConsentButton consentId={consent.id} />
                    )
                  ) : null}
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
                  href={buildConsentHref({ status, page: meta.page - 1 })}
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
                  href={buildConsentHref({ status, page: meta.page + 1 })}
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
