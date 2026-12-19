import { BrandLockup } from "@swastholink/ui/components/brand"
import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import type { ReactNode } from "react"
import { SignOutButton } from "@/components/shared/sign-out-button"
import { siteConfig } from "@/config/site"

export function ProviderEntryShell({ children }: { children: ReactNode }) {
  return (
    <div className="flex min-h-svh flex-col">
      <header className="shrink-0 border-b border-border bg-background">
        <Container
          size="xl"
          className="flex min-h-16 items-center justify-between gap-4 py-2"
        >
          <a
            href={siteConfig.webUrl}
            className="inline-flex min-w-0 items-center rounded-lg outline-none focus-visible:ring-3 focus-visible:ring-ring/50"
          >
            <BrandLockup
              brand={siteConfig.name}
              product="Provider Workspace"
              markClassName="size-8"
            />
          </a>
          <div className="flex shrink-0 items-center gap-2">
            <ThemeToggle />
            <ButtonLink
              href={siteConfig.webUrl}
              variant="outline"
              size="sm"
              className="hidden sm:inline-flex"
            >
              Public site
            </ButtonLink>
            <SignOutButton iconOnly />
          </div>
        </Container>
      </header>

      <main className="min-w-0 flex-1">{children}</main>

      <footer className="shrink-0 border-t">
        <Container
          size="xl"
          className="flex flex-wrap items-center justify-between gap-2 py-4 text-xs text-muted-foreground"
        >
          <span>
            © {new Date().getFullYear()} {siteConfig.name}
          </span>
          <a
            href={`mailto:${siteConfig.supportEmail}`}
            className="underline-offset-4 hover:text-foreground hover:underline"
          >
            Provider support
          </a>
        </Container>
      </footer>
    </div>
  )
}
