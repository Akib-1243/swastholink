import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { NavList } from "@/components/layout/nav-list"
import { navigation, type NavigationItem } from "@/config/navigation"
import { routes } from "@/config/routes"
import { PaymentList } from "@/features/billing"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Billing" }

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

export default async function BillingPage({ searchParams }: Props) {
  await requireAuth(routes.billing.index)
  const resolved = await searchParams
  const page = parsePage(resolved.page)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Billing"
        description="What you have paid, and against which invoice."
      />
      <NavList
        label="Billing sections"
        links={(navigation.account as readonly NavigationItem[])
          .filter((item) =>
            ["Balance owed", "Orders", "Payments"].includes(item.title)
          )
          .map((item) => ({
            label: item.title,
            href: item.href,
            icon: item.icon,
          }))}
      />
      <Suspense
        key={page}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
          </div>
        }
      >
        <PaymentList page={page} />
      </Suspense>
    </Container>
  )
}
