import { BrandLockup } from "@swastholink/ui/components/brand"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { siteConfig } from "@/config/site"

/** Borderless header for the signed-out screens: brand on the left, theme and help on the right. */
export function AuthHeader() {
  return (
    <header className="flex h-16 shrink-0 items-center justify-between px-4 sm:px-6">
      <a
        href={siteConfig.webUrl}
        className="inline-flex min-w-0 items-center rounded-full px-1 outline-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
      >
        <BrandLockup
          brand={siteConfig.name}
          product="Account"
          markClassName="size-7"
        />
      </a>
      <div className="flex items-center gap-2">
        <ThemeToggle />
        <a
          href={`mailto:${siteConfig.supportEmail}`}
          className="rounded-full bg-muted/60 px-3.5 py-1.5 text-xs font-medium text-muted-foreground shadow-sm shadow-foreground/5 ui-feedback hover:bg-card hover:text-foreground"
        >
          Help
        </a>
      </div>
    </header>
  )
}
