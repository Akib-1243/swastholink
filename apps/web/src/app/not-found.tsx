import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import Link from "next/link"
import { PublicSiteLayout } from "@/components/layout/site-layout"
import { navigation } from "@/config/navigation"
import { routes } from "@/config/routes"

export default function NotFound() {
  return (
    <PublicSiteLayout>
      <Container size="lg" className="space-y-8 py-16">
        <EmptyState
          icon="search"
          title="Page not found"
          description="This page does not exist or is no longer published."
          action={
            <ButtonLink href={routes.discovery.search}>
              Search SwasthoLink
            </ButtonLink>
          }
        />
        <nav
          aria-label="Directories"
          className="flex flex-wrap justify-center gap-2"
        >
          {navigation.public.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              className="rounded-full border border-border px-3 py-2 text-sm text-muted-foreground hover:bg-muted hover:text-foreground focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none"
            >
              {item.title}
            </Link>
          ))}
        </nav>
      </Container>
    </PublicSiteLayout>
  )
}
