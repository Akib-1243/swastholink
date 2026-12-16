"use client"

import { ButtonLink } from "@swastholink/ui/components/button"
import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { accountPath, routes } from "@/lib/routes"
import { useParticipations } from "../hooks/use-participations"
import { ParticipationCard } from "./participation-card"

export function ParticipationList() {
  const { data: items, isPending, isError, refetch } = useParticipations()

  if (isPending) return <Skeleton className="h-44 w-full rounded-xl" />
  if (isError)
    return (
      <ErrorState
        description="Could not load participations."
        onRetry={() => void refetch()}
      />
    )
  if (items.length === 0)
    return (
      <EmptyCard
        message="You have not enrolled in any participation contexts yet."
        action={
          <ButtonLink
            href={accountPath(routes.onboarding.accountType)}
            size="sm"
          >
            Start onboarding
          </ButtonLink>
        }
      />
    )

  return (
    <div className="grid gap-4 md:grid-cols-2">
      {items.map((item) => (
        <ParticipationCard
          key={`${item.kind}-${item.id}`}
          participation={item}
        />
      ))}
    </div>
  )
}
