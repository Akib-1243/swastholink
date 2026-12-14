"use client"

import { ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Badge } from "@swastholink/ui/components/badge"
import { accountPath, routes } from "@/lib/routes"

const options = [
  {
    title: "Patient",
    badge: "Personal health",
    description:
      "Maintain personal health records, appointments, prescriptions, and consent-based sharing.",
    href: routes.onboarding.patient,
    cta: "Enroll as patient",
  },
  {
    title: "Healthcare Professional",
    badge: "Clinical practice",
    description:
      "Set up your clinical profile, submit credentials for verification, and manage your practice workspace.",
    href: routes.onboarding.professional,
    cta: "Enroll as professional",
  },
  {
    title: "Healthcare Organization",
    badge: "Hospital / clinic",
    description:
      "Register a hospital, clinic, diagnostic center, or pharmacy and manage organization workspaces.",
    href: routes.onboarding.organization,
    cta: "Register organization",
  },
] as const

export default function OnboardingAccountTypePage() {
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
      <div className="grid gap-4 md:grid-cols-3">
        {options.map((option) => (
          <Card key={option.href} className="flex flex-col justify-between">
            <CardHeader>
              <Badge variant="outline" className="w-fit">
                {option.badge}
              </Badge>
              <CardTitle className="mt-2 text-lg">{option.title}</CardTitle>
              <CardDescription>{option.description}</CardDescription>
            </CardHeader>
            <CardContent>
              <ButtonLink
                href={accountPath(option.href)}
                className="w-full"
                size="sm"
              >
                {option.cta}
              </ButtonLink>
            </CardContent>
          </Card>
        ))}
      </div>
      <div className="text-center">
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
