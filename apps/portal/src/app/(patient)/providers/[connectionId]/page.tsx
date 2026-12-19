import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { icons } from "@swastholink/ui/icons"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"
import { ConnectionDetail } from "@/features/provider-connections"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Provider connection" }

interface Props {
  readonly params: Promise<{ connectionId: string }>
}

export default async function ProviderConnectionPage({ params }: Props) {
  const { connectionId } = await params
  await requireAuth(routes.providers.connection(connectionId))
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Provider connection"
        actions={
          <Link
            href={routes.providers.connected}
            className={buttonVariants({ variant: "outline" })}
          >
            <icons.arrow aria-hidden="true" className="rotate-180" />
            All providers
          </Link>
        }
      />
      <ConnectionDetail id={connectionId} />
    </Container>
  )
}
