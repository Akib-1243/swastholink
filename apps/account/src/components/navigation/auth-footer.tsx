import { siteConfig } from "@/config/site"

export function AuthFooter() {
  return (
    <footer className="flex shrink-0 flex-wrap items-center justify-center gap-x-3 gap-y-1 px-4 py-4 text-[11px] text-muted-foreground">
      <a
        href={`${siteConfig.webUrl}/terms`}
        rel="noopener noreferrer"
        className="underline-offset-4 hover:text-foreground hover:underline"
      >
        Terms of Service
      </a>
      <span aria-hidden="true">·</span>
      <a
        href={`${siteConfig.webUrl}/privacy`}
        rel="noopener noreferrer"
        className="underline-offset-4 hover:text-foreground hover:underline"
      >
        Privacy Policy
      </a>
      <span aria-hidden="true">·</span>
      <span>© {new Date().getFullYear()} SwasthoLink</span>
    </footer>
  )
}
