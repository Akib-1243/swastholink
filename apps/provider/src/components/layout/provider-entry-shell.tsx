import { BrandLockup } from "@swastholink/ui/components/brand"
import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import type { ReactNode } from "react"
import { SignOutButton } from "@/components/shared/sign-out-button"
import { siteConfig } from "@/config/site"

/** Signed-in entry layout for onboarding and workspace pick: borderless header, soft glow, tonal footer. */
export function ProviderEntryShell({ children }: { children: ReactNode }) {
  return (
    <div className="relative flex min-h-svh flex-col overflow-hidden">
      <div
        aria-hidden="true"
        className="pointer-events-none absolute -top-40 left-1/2 size-[34rem] -translate-x-1/2 rounded-full bg-primary/10 blur-3xl"
      />
      <div className="relative flex min-h-svh flex-col">
        <header className="shrink-0">
          <Container
            size="xl"
            className="flex min-h-16 items-center justify-between gap-4 py-2"
          >
            <a
              href={siteConfig.webUrl}
              className="inline-flex min-w-0 items-center rounded-full px-1 outline-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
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
                variant="ghost"
                size="sm"
                className="hidden rounded-full bg-muted/60 shadow-sm shadow-foreground/5 sm:inline-flex"
              >
                Public site
              </ButtonLink>
              <SignOutButton iconOnly />
            </div>
          </Container>
        </header>

        <main className="min-w-0 flex-1">{children}</main>

        <footer className="shrink-0 bg-muted/40">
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
    </div>
  )
}
