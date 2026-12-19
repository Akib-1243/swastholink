"use client"

import { ButtonLink } from "@swastholink/ui/components/button"
import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { accountPath, routes } from "@/lib/routes"
import { useParticipations } from "../hooks/use-participations"
import { ParticipationCard } from "./participation-card"

export function ParticipationList() {
  const { data: items, isPending, isError, refetch } = useParticipations()

  if (isPending) return <Skeleton className="h-44 w-full" />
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
    <MotionList as="div" className="grid gap-4 md:grid-cols-2">
      {items.map((item) => (
        <MotionItem key={`${item.kind}-${item.id}`} as="div" className="h-full">
          <ParticipationCard participation={item} />
        </MotionItem>
      ))}
    </MotionList>
  )
}
