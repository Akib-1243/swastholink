import { BrandLockup } from "@swastholink/ui/components/brand"
import { Container } from "@swastholink/ui/components/container"
import type { ReactNode } from "react"
import { siteConfig } from "@/config/site"

export function SharedRecordShell({ children }: { children: ReactNode }) {
  return (
    <div className="flex min-h-svh flex-col bg-background">
      <header className="shrink-0 border-b border-border bg-background/85 backdrop-blur supports-[backdrop-filter]:bg-background/70">
        <Container
          size="lg"
          className="flex min-h-16 items-center justify-between gap-4 py-2"
        >
          <a
            href={siteConfig.webUrl}
            className="inline-flex min-w-0 items-center rounded-full px-2 py-1 outline-none focus-visible:outline-2 focus-visible:outline-solid focus-visible:outline-ring"
          >
            <BrandLockup
              brand={siteConfig.name}
              product="Shared health record"
              markClassName="size-8"
            />
          </a>
          <span className="hidden rounded-full border border-border bg-muted/40 px-3 py-1 text-xs font-medium text-muted-foreground sm:inline">
            Shared with you
          </span>
        </Container>
      </header>

      <main className="mx-auto w-full max-w-4xl flex-1 px-4 py-8 sm:px-6 sm:py-10">
        {children}
      </main>

      <footer className="shrink-0 border-t border-border">
        <Container
          size="lg"
          className="flex flex-wrap items-center justify-between gap-2 py-4 text-xs text-muted-foreground"
        >
          <a
            href={`mailto:${siteConfig.supportEmail}`}
            className="underline-offset-4 hover:text-foreground hover:underline"
          >
            Need help?
          </a>
          <a
            href={`${siteConfig.webUrl}/privacy`}
            className="underline-offset-4 hover:text-foreground hover:underline"
          >
            Privacy
          </a>
        </Container>
      </footer>
    </div>
  )
}
