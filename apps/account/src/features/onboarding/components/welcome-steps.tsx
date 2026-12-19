"use client"

import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { icons, type IconName } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/lib/routes"
import { useAccountSession } from "../hooks/use-account-session"

interface Step {
  readonly title: string
  readonly description: string
  readonly done: boolean
  readonly href: string
  readonly action: string
  readonly icon: IconName
}

/** A new account's first three steps, each marked done from what the server knows. */
export function WelcomeSteps() {
  const session = useAccountSession()
  if (session.isPending) return <Skeleton className="h-72 w-full" />
  if (session.isError) {
    return (
      <ErrorState
        title="Your account could not be loaded"
        description="Try again in a moment."
        onRetry={() => void session.refetch()}
      />
    )
  }
  const { identity, participations } = session.data
  const firstName = identity.name.trim().split(/\s+/)[0] ?? identity.name
  const steps: Step[] = [
    {
      title: "Verify your email",
      description: "We use it to reach you and to help you back in if you forget your password.",
      done: identity.emailVerified,
      href: routes.auth.verifyEmail,
      action: "Verify email",
      icon: "mail",
    },
    {
      title: "Tell us how you use SwasthoLink",
      description: "As a patient, a healthcare professional or an organization. You can add more later.",
      done: participations.length > 0,
      href: routes.onboarding.accountType,
      action: "Choose",
      icon: "users",
    },
    {
      title: "Check your details",
      description: "Your name and contact details as clinicians will see them.",
      done: false,
      href: routes.account.profile,
      action: "Open profile",
      icon: "user",
    },
  ]
  const done = steps.filter((step) => step.done).length

  return (
    <div className="space-y-6">
      <Card>
        <CardContent className="space-y-3 py-6">
          <p className="text-2xl font-semibold">Welcome, {firstName}</p>
          <p className="text-sm text-muted-foreground">
            A few steps and your account is ready. {done} of {steps.length} done.
          </p>
          <div className="h-2 rounded-full bg-muted" aria-hidden="true">
            <div className="h-full rounded-full bg-primary transition-[width]" style={{ width: `${(done / steps.length) * 100}%` }} />
          </div>
        </CardContent>
      </Card>
      <ol className="space-y-3">
        {steps.map((step, index) => {
          const Icon = icons[step.done ? "check" : step.icon]
          return (
            <li key={step.title}>
              <Card>
                <CardContent className="flex flex-col gap-4 sm:flex-row sm:items-center">
                  <span
                    className={cn(
                      "flex size-11 shrink-0 items-center justify-center rounded-full",
                      step.done ? "bg-success/15 text-success" : "bg-primary/10 text-primary"
                    )}
                  >
                    <Icon className="size-5" aria-hidden="true" />
                  </span>
                  <div className="min-w-0 flex-1">
                    <p className="font-medium">
                      <span className="text-muted-foreground">Step {index + 1}. </span>
                      {step.title}
                      {step.done ? <span className="sr-only"> (done)</span> : null}
                    </p>
                    <p className="text-sm text-muted-foreground">{step.description}</p>
                  </div>
                  {step.done ? (
                    <span className="text-sm font-medium text-success">Done</span>
                  ) : (
                    <Link href={step.href} className={buttonVariants({ size: "sm" })}>
                      {step.action}
                    </Link>
                  )}
                </CardContent>
              </Card>
            </li>
          )
        })}
      </ol>
      <Link href={routes.account.overview} className={buttonVariants({ variant: "ghost" })}>
        Go to your account
        <icons.arrow aria-hidden="true" />
      </Link>
    </div>
  )
}
