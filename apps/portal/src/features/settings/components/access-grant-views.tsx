import type { PatientAccessGrant } from "@swastholink/contracts"
import { Avatar, AvatarFallback } from "@swastholink/ui/components/avatar"
import { Badge } from "@swastholink/ui/components/badge"
import { Card } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import Link from "next/link"
import {
  formatDate,
  formatDateTime,
  humanize,
} from "@/components/common/format"
import { LoadError } from "@/components/common/load-error"
import { PagePager } from "@/components/common/page-pager"
import { RecordDetails } from "@/components/common/record-details"
import { StatusBadge } from "@/components/common/status-badge"
import { routes } from "@/config/routes"
import { getAccessGrant, getAccessGrants } from "../api/get-access-grants"
import { RevokeAccessGrantButton } from "./revoke-access-grant-button"

function scopes(grant: PatientAccessGrant) {
  return (
    <span className="flex flex-wrap gap-1">
      {grant.scopes.map((scope, index) => (
        <Badge key={index} variant="outline">
          {humanize(scope.action)}{" "}
          {scope.recordKind
            ? humanize(scope.recordKind)?.toLowerCase()
            : "all records"}
        </Badge>
      ))}
    </span>
  )
}

function initials(name: string): string {
  return (
    name
      .split(/\s+/)
      .filter(Boolean)
      .slice(0, 2)
      .map((part) => part[0])
      .join("")
      .toUpperCase() || "PR"
  )
}

/** How much of the grant's time has passed, and how many days are left. */
function timeLeft(
  grant: PatientAccessGrant
): { share: number; text: string } | null {
  if (!grant.validUntil) return null
  const start = new Date(grant.validFrom ?? grant.validUntil).getTime()
  const end = new Date(grant.validUntil).getTime()
  const now = Date.now()
  const share =
    end > start ? Math.min(1, Math.max(0, (now - start) / (end - start))) : 1
  const days = Math.ceil((end - now) / 86_400_000)
  return {
    share,
    text: days > 0 ? `${days} day${days === 1 ? "" : "s"} left` : "Ended",
  }
}

/** Who can open which of the patient's records, and until when, as one card each. */
export async function AccessGrantList({ page }: { readonly page: number }) {
  const outcome = await getAccessGrants(page)
  if (outcome.status === "error") return <LoadError what="Your access grants" />
  const grants = outcome.value.data
  const active = grants.filter((grant) => grant.status === "active").length
  if (grants.length === 0) {
    return (
      <Card>
        <EmptyState
          icon="key"
          title="You have not granted access"
          description="When you let a provider open your records, the grant appears here and you can withdraw it at any time."
        />
      </Card>
    )
  }
  return (
    <div className="space-y-4">
      <p className="text-sm text-muted-foreground">
        <span className="font-semibold text-foreground">{active}</span> provider
        {active === 1 ? "" : "s"} can open your records right now.
      </p>
      <ul className="grid gap-3 md:grid-cols-2">
        {grants.map((grant) => {
          const name = grant.recipient.name ?? "Provider"
          const left = grant.status === "active" ? timeLeft(grant) : null
          return (
            <li key={grant.id} className="h-full">
              <Link
                href={routes.settings.accessGrant(grant.id)}
                className="block h-full space-y-3 rounded-2xl bg-card p-4 shadow-sm shadow-foreground/5 ui-feedback outline-none hover:border-primary/40 hover:bg-primary/5 focus-visible:outline-2 focus-visible:outline-ring"
              >
                <div className="flex items-start gap-3">
                  <Avatar>
                    <AvatarFallback>{initials(name)}</AvatarFallback>
                  </Avatar>
                  <div className="min-w-0 flex-1">
                    <p className="truncate font-medium">{name}</p>
                    <p className="text-sm text-muted-foreground">
                      {humanize(grant.purpose)}
                    </p>
                  </div>
                  <StatusBadge status={grant.status} />
                </div>
                {scopes(grant)}
                {left ? (
                  <div className="space-y-1.5">
                    <div
                      className="h-1.5 rounded-full bg-muted"
                      aria-hidden="true"
                    >
                      <div
                        className="h-full rounded-full bg-primary"
                        style={{ width: `${(1 - left.share) * 100}%` }}
                      />
                    </div>
                    <p className="text-xs text-muted-foreground">
                      {left.text} · until {formatDate(grant.validUntil)}
                    </p>
                  </div>
                ) : null}
              </Link>
            </li>
          )
        })}
      </ul>
      <PagePager basePath={routes.settings.access} meta={outcome.value.meta} />
    </div>
  )
}

/** One grant, with withdrawal while it is still active. */
export async function AccessGrantDetail({ id }: { readonly id: string }) {
  const outcome = await getAccessGrant(id)
  if (outcome.status === "error") return <LoadError what="This access grant" />
  const grant = outcome.value
  return (
    <RecordDetails
      title={grant.recipient.name ?? "Provider"}
      fields={[
        { label: "Status", value: <StatusBadge status={grant.status} /> },
        { label: "Purpose", value: humanize(grant.purpose) },
        { label: "From", value: formatDateTime(grant.validFrom) },
        { label: "Until", value: formatDateTime(grant.validUntil) },
        { label: "What they may do", value: scopes(grant) },
      ]}
    >
      {grant.status === "active" ? (
        <RevokeAccessGrantButton id={grant.id} />
      ) : null}
    </RecordDetails>
  )
}
