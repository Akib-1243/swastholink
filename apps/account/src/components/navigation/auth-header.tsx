import { BrandLockup } from "@swastholink/ui/components/brand"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { siteConfig } from "@/config/site"

export function AuthHeader() {
  return (
    <header className="flex h-14 shrink-0 items-center justify-between px-4 sm:px-6">
      <a
        href={siteConfig.webUrl}
        className="inline-flex min-w-0 items-center rounded-lg outline-none focus-visible:ring-3 focus-visible:ring-ring/50"
      >
        <BrandLockup
          brand={siteConfig.name}
          product="Account"
          markClassName="size-6"
        />
      </a>
      <div className="flex items-center gap-3">
        <ThemeToggle />
        <a
          href={`mailto:${siteConfig.supportEmail}`}
          className="text-xs text-muted-foreground transition-colors hover:text-foreground"
        >
          Help
        </a>
      </div>
    </header>
  )
}
