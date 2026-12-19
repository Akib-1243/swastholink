import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import Link from "next/link"
import { pageFrom } from "@/components/common/format"
import { routes } from "@/config/routes"
import { AccessGrantList } from "@/features/settings"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Access grants" }

interface Props {
  readonly searchParams: Promise<{ page?: string | string[] }>
}

export default async function SettingsAccessPage({ searchParams }: Props) {
  await requireAuth(routes.settings.access)
  const page = pageFrom((await searchParams).page)
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Access grants"
        description="Who can open your records, for what, and until when. Withdraw any of them at any time."
        actions={
          <Link
            href={routes.settings.consent}
            className={buttonVariants({ variant: "outline" })}
          >
            Manage consent
          </Link>
        }
      />
      <AccessGrantList page={page} />
    </Container>
  )
}
