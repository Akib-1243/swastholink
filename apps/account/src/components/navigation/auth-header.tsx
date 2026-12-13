import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { siteConfig } from "@/config/site"

export function AuthHeader() {
  return (
    <header className="flex h-14 shrink-0 items-center justify-between px-4 sm:px-6">
      <a
        href={siteConfig.webUrl}
        className="inline-flex items-center gap-2 text-xs font-semibold tracking-tight text-foreground"
      >
        <span className="flex size-6 shrink-0 items-center justify-center bg-primary text-[11px] font-bold text-primary-foreground">
          SL
        </span>
        <span>SwasthoLink</span>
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
