import { Badge } from "@swastholink/ui/components/badge"
import { Button, ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import type { FormEvent, ReactNode } from "react"
import { accountPath, routes } from "@/lib/routes"

/** The card shared by the three enrollment forms. */
export function EnrollmentFormCard({
  step,
  title,
  description,
  error,
  pending,
  submitLabel,
  pendingLabel,
  children,
  onSubmit,
}: {
  readonly step: string
  readonly title: string
  readonly description: string
  readonly error: string | null
  readonly pending: boolean
  readonly submitLabel: string
  readonly pendingLabel: string
  readonly children: ReactNode
  readonly onSubmit: () => void
}) {
  function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    onSubmit()
  }

  return (
    <Card className="w-full max-w-md">
      <CardHeader>
        <Badge variant="secondary" className="w-fit">
          Step 2 of 2 · {step}
        </Badge>
        <CardTitle className="mt-2 text-xl">{title}</CardTitle>
        <CardDescription>{description}</CardDescription>
      </CardHeader>
      <form onSubmit={handleSubmit} noValidate className="flex flex-col gap-6">
        <CardContent className="space-y-4">
          {error ? <StatusBanner tone="error" title={error} /> : null}
          {children}
        </CardContent>
        <CardFooter className="flex justify-between gap-2">
          <ButtonLink
            href={accountPath(routes.onboarding.accountType)}
            variant="outline"
            size="sm"
          >
            Back
          </ButtonLink>
          <Button type="submit" disabled={pending}>
            {pending ? pendingLabel : submitLabel}
          </Button>
        </CardFooter>
      </form>
    </Card>
  )
}
