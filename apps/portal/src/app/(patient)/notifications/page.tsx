import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { NotificationList } from "@/features/notifications"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Notifications" }

interface Props {
  readonly searchParams: Promise<{
    page?: string | string[]
    unread?: string | string[]
  }>
}

function parsePage(raw: string | string[] | undefined): number {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value || !/^[1-9]\d*$/.test(value)) {
    return 1
  }
  const parsed = Number.parseInt(value, 10)
  return Number.isSafeInteger(parsed) && parsed >= 1 ? parsed : 1
}

export default async function NotificationsPage({ searchParams }: Props) {
  await requireAuth(routes.notifications)
  const resolved = await searchParams
  const page = parsePage(resolved.page)
  const unreadValue = Array.isArray(resolved.unread)
    ? resolved.unread[0]
    : resolved.unread
  const unread = unreadValue === "1" || unreadValue === "true" ? true : undefined

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Notifications"
        description="Reminders, results and changes to your health information."
      />
      <Suspense
        key={`${unread ? "unread" : "all"}-${page}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <NotificationList page={page} unread={unread} />
      </Suspense>
    </Container>
  )
}
