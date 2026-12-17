import type { ConsentStatus } from "@swastholink/contracts"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { ConsentFilters, ConsentList } from "@/features/consent"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Consent" }

const CONSENT_STATUSES = [
  "requested",
  "denied",
  "active",
  "revoked",
  "expired",
] as const satisfies readonly ConsentStatus[]

function parseStatus(
  raw: string | string[] | undefined
): ConsentStatus | undefined {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value) {
    return undefined
  }
  return (CONSENT_STATUSES as readonly string[]).includes(value)
    ? (value as ConsentStatus)
    : undefined
}

function parsePage(raw: string | string[] | undefined): number {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value || !/^[1-9]\d*$/.test(value)) {
    return 1
  }
  const parsed = Number.parseInt(value, 10)
  return Number.isSafeInteger(parsed) && parsed >= 1 ? parsed : 1
}

interface Props {
  readonly searchParams: Promise<{
    status?: string | string[]
    page?: string | string[]
  }>
}

export default async function SettingsConsentPage({ searchParams }: Props) {
  await requireAuth(routes.settings.consent)
  const resolved = await searchParams
  const status = parseStatus(resolved.status)
  const page = parsePage(resolved.page)

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Consent"
        description="Who may read or change your health records, and for how long. You can withdraw any consent at any time."
      />
      <ConsentFilters activeStatus={status} />
      <Suspense
        key={`${status ?? "all"}-${page}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <ConsentList status={status} page={page} />
      </Suspense>
    </Container>
  )
}
