"use client"

import type { AccountSessionResponse } from "@swastholink/contracts"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ProgressRing } from "@swastholink/ui/components/progress-ring"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/lib/routes"
import { useSignedInSessions } from "../hooks/use-signed-in-sessions"

/**
 * How ready the account is, from what the server knows, with the next thing to
 * do one click away, and how many places it is signed in. Borderless surfaces:
 * done steps glow green, to-do steps are tonal.
 */
export function AccountChecklist({
  session,
}: {
  readonly session: AccountSessionResponse
}) {
  const signedIn = useSignedInSessions()
  const checks = [
    {
      label: "Email verified",
      done: session.identity.emailVerified,
      href: routes.auth.verifyEmail,
    },
    {
      label: "Role added",
      done: session.participations.length > 0,
      href: routes.onboarding.accountType,
    },
    {
      label: "Role verified",
      done: session.participations.some(
        (p) => p.status === "verified" || p.status === "active"
      ),
      href: routes.account.verification,
    },
    {
      label: "Workspace joined",
      done: session.memberships.some((m) => m.status === "active"),
      href: routes.account.invitations,
    },
  ]
  const done = checks.filter((check) => check.done).length
  const devices = signedIn.data?.length

  return (
    <div className="grid gap-4 md:grid-cols-[minmax(0,1fr)_16rem]">
      <Card className="rounded-3xl">
        <CardHeader>
          <CardTitle>Account setup</CardTitle>
          <CardDescription>
            {done === checks.length
              ? "Everything is set up."
              : "Finish these to use every part of SwasthoLink."}
          </CardDescription>
        </CardHeader>
        <CardContent className="flex flex-col gap-6 sm:flex-row sm:items-center">
          <ProgressRing
            value={done}
            max={checks.length}
            size={112}
            label={`${done} of ${checks.length} setup steps done`}
          >
            <span className="text-2xl font-semibold tabular-nums">
              {done}/{checks.length}
            </span>
          </ProgressRing>
          <ul className="grid flex-1 gap-2 sm:grid-cols-2">
            {checks.map((check) => {
              const Icon = check.done ? icons.check : icons.clock
              return (
                <li key={check.label}>
                  <Link
                    href={check.href}
                    className={cn(
                      "flex items-center gap-2.5 rounded-2xl px-3.5 py-2.5 text-sm font-medium transition ui-feedback duration-300 outline-none hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-ring motion-safe:transition-all motion-reduce:transition-none",
                      check.done
                        ? "bg-success/10 text-foreground shadow-sm shadow-success/10 hover:shadow-success/20"
                        : "bg-muted/50 text-muted-foreground hover:bg-primary/5 hover:text-foreground"
                    )}
                  >
                    <span
                      className={cn(
                        "flex size-7 shrink-0 items-center justify-center rounded-full",
                        check.done
                          ? "bg-success/15 text-success"
                          : "bg-card text-muted-foreground shadow-sm shadow-foreground/10"
                      )}
                      aria-hidden="true"
                    >
                      <Icon className="size-4 shrink-0" />
                    </span>
                    {check.label}
                    <span className="sr-only">
                      {check.done ? " (done)" : " (to do)"}
                    </span>
                  </Link>
                </li>
              )
            })}
          </ul>
        </CardContent>
      </Card>
      <Link
        href={routes.security.sessions}
        className="flex flex-col justify-between rounded-3xl bg-gradient-to-br from-primary/10 via-card to-card p-5 shadow-sm shadow-foreground/5 transition ui-feedback duration-300 outline-none hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/15 focus-visible:outline-2 focus-visible:outline-ring motion-reduce:transition-none"
      >
        <span className="flex items-center gap-2 text-sm font-medium text-muted-foreground">
          <span className="flex size-9 items-center justify-center rounded-2xl bg-primary/10 text-primary">
            <icons.monitor aria-hidden="true" className="size-4" />
          </span>
          Signed in on
        </span>
        <span className="text-4xl font-semibold tabular-nums">
          {devices ?? "—"}
        </span>
        <span className="text-sm text-muted-foreground">
          {devices === undefined
            ? "Loading your devices"
            : `device${devices === 1 ? "" : "s"} · review and sign out`}
        </span>
      </Link>
    </div>
  )
}
