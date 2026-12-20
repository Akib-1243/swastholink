"use client"

import type { ModeratedListingKind } from "@swastholink/api-client"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useState } from "react"
import { GovernanceAction } from "@/components/shared"
import {
  useListingModeration,
  useModeratedListings,
  useRefreshListings,
} from "../hooks/use-listing-moderation"

const KINDS: readonly { value: ModeratedListingKind; label: string }[] = [
  { value: "testOffering", label: "Lab test offerings" },
  { value: "serviceOffering", label: "Service offerings" },
  { value: "package", label: "Packages" },
]

const REASON_LABELS: Record<string, string> = {
  policy_violation: "Breaks platform policy",
  security_review: "Security review",
  user_request: "Owner asked",
  administrative: "Administrative",
}

/** Platform reviewers take single provider listings off the public site, or put them back. */
export function ListingModerationView() {
  const [kind, setKind] = useState<ModeratedListingKind>("testOffering")
  const [show, setShow] = useState<"all" | "suspended" | "live">("all")
  const [search, setSearch] = useState("")
  const [page, setPage] = useState(1)
  const [message, setMessage] = useState("")
  const filters = {
    search: search.trim() || undefined,
    suspended: show === "all" ? undefined : show === "suspended",
    page,
  }
  const list = useModeratedListings(kind, filters)
  const moderation = useListingModeration(kind)
  const refresh = useRefreshListings()
  const pages = list.data
    ? Math.max(1, Math.ceil(list.data.meta.total / list.data.meta.perPage))
    : 1

  function done(text: string) {
    setMessage(text)
    void refresh()
  }

  return (
    <div className="space-y-5">
      <div className="flex flex-wrap items-end gap-3">
        <label className="grid gap-1 text-sm">
          Kind
          <NativeSelect
            value={kind}
            onChange={(event) => {
              setKind(event.target.value as ModeratedListingKind)
              setPage(1)
            }}
          >
            {KINDS.map((option) => (
              <NativeSelectOption key={option.value} value={option.value}>
                {option.label}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </label>
        <label className="grid gap-1 text-sm">
          Show
          <NativeSelect
            value={show}
            onChange={(event) => {
              setShow(event.target.value as typeof show)
              setPage(1)
            }}
          >
            <NativeSelectOption value="all">All</NativeSelectOption>
            <NativeSelectOption value="suspended">Suspended</NativeSelectOption>
            <NativeSelectOption value="live">Not suspended</NativeSelectOption>
          </NativeSelect>
        </label>
        <label className="grid gap-1 text-sm">
          Name
          <Input
            value={search}
            placeholder="Search by name"
            onChange={(event) => {
              setSearch(event.target.value)
              setPage(1)
            }}
          />
        </label>
      </div>
      {message ? (
        <p role="status" className="text-sm text-primary">
          {message}
        </p>
      ) : null}
      {list.isPending ? (
        <Skeleton className="h-48 w-full rounded-xl" />
      ) : list.isError ? (
        <p role="alert" className="text-sm text-destructive">
          The listings could not be loaded.{" "}
          <Button variant="link" onClick={() => void list.refetch()}>
            Retry
          </Button>
        </p>
      ) : list.data.data.length === 0 ? (
        <EmptyState
          icon="search"
          title="No listings"
          description="Nothing matches these filters."
        />
      ) : (
        <ul className="space-y-3">
          {list.data.data.map((listing) => (
            <li
              key={listing.id}
              className="flex flex-col gap-3 rounded-xl border border-border bg-card p-4 lg:flex-row lg:items-center lg:justify-between"
            >
              <div className="min-w-0 space-y-1">
                <p className="flex flex-wrap items-center gap-2 font-medium">
                  {listing.name ?? "Unnamed listing"}
                  {listing.publicationStatus ? (
                    <Badge variant="outline">{listing.publicationStatus}</Badge>
                  ) : null}
                  {listing.platformSuspended ? (
                    <Badge variant="destructive">Suspended</Badge>
                  ) : null}
                </p>
                <p className="text-sm text-muted-foreground">
                  {listing.provider ?? "Unknown provider"}
                  {listing.platformSuspensionReason
                    ? ` · ${REASON_LABELS[listing.platformSuspensionReason] ?? listing.platformSuspensionReason}`
                    : ""}
                </p>
              </div>
              {listing.platformSuspended ? (
                <GovernanceAction
                  label="Restore"
                  defaultReason="resolved"
                  onSubmit={(reasonCode) =>
                    moderation.restore(listing.id, listing.version, reasonCode)
                  }
                  onDone={done}
                />
              ) : (
                <GovernanceAction
                  label="Suspend"
                  destructive
                  defaultReason="policy_violation"
                  confirmText={`Take "${listing.name ?? "this listing"}" off the public site?`}
                  onSubmit={(reasonCode) =>
                    moderation.suspend(listing.id, listing.version, reasonCode)
                  }
                  onDone={done}
                />
              )}
            </li>
          ))}
        </ul>
      )}
      {pages > 1 ? (
        <div className="flex items-center gap-3 text-sm">
          <Button
            size="sm"
            variant="outline"
            disabled={page <= 1}
            onClick={() => setPage((current) => current - 1)}
          >
            Previous
          </Button>
          Page {page} of {pages}
          <Button
            size="sm"
            variant="outline"
            disabled={page >= pages}
            onClick={() => setPage((current) => current + 1)}
          >
            Next
          </Button>
        </div>
      ) : null}
    </div>
  )
}
