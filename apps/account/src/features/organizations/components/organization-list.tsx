"use client"

import { ButtonLink } from "@swastholink/ui/components/button"
import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { accountPath, routes } from "@/lib/routes"
import { useOrganizations } from "../hooks/use-organizations"
import { OrganizationCard } from "./organization-card"

export function OrganizationList() {
  const { data: items, loading, error, reload } = useOrganizations()

  if (loading) return <Skeleton className="h-44 w-full rounded-xl" />
  if (error || !items)
    return <ErrorState description={error ?? undefined} onRetry={reload} />
  if (items.length === 0)
    return (
      <EmptyCard
        message="You do not belong to any healthcare organizations yet."
        action={
          <ButtonLink
            href={accountPath(routes.onboarding.organization)}
            size="sm"
          >
            Register an organization
          </ButtonLink>
        }
      />
    )

  return (
    <div className="grid gap-4 md:grid-cols-2">
      {items.map((item) => (
        <OrganizationCard key={item.id} organization={item} />
      ))}
    </div>
  )
}
