import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { EmergencyContactList } from "@/features/emergency"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Emergency information" }

interface Props {
  readonly searchParams: Promise<{ page?: string | string[] }>
}

function parsePage(raw: string | string[] | undefined): number {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value || !/^[1-9]\d*$/.test(value)) {
    return 1
  }
  const parsed = Number.parseInt(value, 10)
  return Number.isSafeInteger(parsed) && parsed >= 1 ? parsed : 1
}

export default async function EmergencyPage({ searchParams }: Props) {
  await requireAuth(routes.emergency.index)
  const page = parsePage((await searchParams).page)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Emergency information"
        description="Get help fast, and keep the people we may call for you up to date."
      />
      <Card>
        <CardContent className="flex flex-col gap-4 sm:flex-row sm:items-center">
          <span className="flex size-14 shrink-0 items-center justify-center rounded-full bg-destructive text-destructive-foreground">
            <icons.emergency className="size-7" aria-hidden="true" />
          </span>
          <div className="min-w-0 flex-1">
            <p className="text-lg font-semibold">Is someone's life at risk?</p>
            <p className="text-sm text-muted-foreground">
              Call the national emergency number now. Do not wait for a reply
              here.
            </p>
          </div>
          <a
            href="tel:999"
            className={buttonVariants({ variant: "destructive", size: "lg" })}
          >
            <icons.phone aria-hidden="true" />
            Call 999
          </a>
        </CardContent>
      </Card>
      <h2 className="text-lg font-semibold tracking-tight">
        Emergency contacts
      </h2>
      <Suspense
        key={page}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full" />
          </div>
        }
      >
        <EmergencyContactList page={page} />
      </Suspense>
    </Container>
  )
}
