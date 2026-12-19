"use client"

import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { accountPath, routes } from "@/lib/routes"
import { accountTypes } from "../utils/enrollment-options"
import { AccountTypeCard } from "./account-type-card"

export function AccountTypeSelection() {
  return (
    <div className="w-full max-w-3xl space-y-6">
      <div className="space-y-1 text-center">
        <Badge variant="secondary">Step 1 of 2</Badge>
        <h1 className="text-2xl font-semibold tracking-tight">
          Choose how you want to participate
        </h1>
        <p className="text-sm text-muted-foreground">
          Participations are additive — you can add additional contexts later
          from your Account console.
        </p>
      </div>
      <MotionList as="div" className="grid gap-4 md:grid-cols-3">
        {accountTypes.map((accountType) => (
          <MotionItem key={accountType.href} as="div" className="h-full">
            <AccountTypeCard accountType={accountType} />
          </MotionItem>
        ))}
      </MotionList>
      <div className="flex flex-wrap items-center justify-center gap-2">
        <ButtonLink
          href={accountPath(routes.onboarding.identity)}
          variant="outline"
          size="sm"
        >
          Review your identity
        </ButtonLink>
        <ButtonLink
          href={accountPath(routes.account.overview)}
          variant="ghost"
          size="sm"
        >
          Skip for now and go to overview
        </ButtonLink>
      </div>
    </div>
  )
}
