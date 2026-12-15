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

/** The card shared by the signed-out forms: heading, error, fields and footer. */
export function AuthFormCard({
  title,
  description,
  error,
  footer,
  children,
  onSubmit,
}: {
  readonly title: string
  readonly description: string
  readonly error: string | null
  readonly footer: ReactNode
  readonly children: ReactNode
  readonly onSubmit: (event: FormEvent<HTMLFormElement>) => void
}) {
  return (
    <Card className="w-full max-w-md">
      <CardHeader>
        <CardTitle className="text-xl">{title}</CardTitle>
        <CardDescription>{description}</CardDescription>
      </CardHeader>
      <form onSubmit={onSubmit} noValidate className="flex flex-col gap-6">
        <CardContent className="space-y-4">
          {error ? <StatusBanner tone="error" title={error} /> : null}
          {children}
        </CardContent>
        <CardFooter className="flex flex-col gap-3">{footer}</CardFooter>
      </form>
    </Card>
  )
}
