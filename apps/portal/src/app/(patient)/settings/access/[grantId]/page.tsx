import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { icons } from "@swastholink/ui/icons"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"
import { AccessGrantDetail } from "@/features/settings"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Access grant" }

interface Props {
  readonly params: Promise<{ grantId: string }>
}

export default async function SettingsAccessGrantPage({ params }: Props) {
  const { grantId } = await params
  await requireAuth(routes.settings.accessGrant(grantId))
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Access grant"
        actions={
          <Link
            href={routes.settings.access}
            className={buttonVariants({ variant: "outline" })}
          >
            <icons.arrow aria-hidden="true" className="rotate-180" />
            All grants
          </Link>
        }
      />
      <AccessGrantDetail id={grantId} />
    </Container>
  )
}
