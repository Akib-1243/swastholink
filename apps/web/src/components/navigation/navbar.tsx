import { ACCOUNT_LOGIN_PATH } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import Link from "next/link"
import { PublicSidebar } from "@/components/navigation/sidebar"
import { navigation } from "@/components/navigation/navigation"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

export function PublicHeader() {
  return (
    <header className="sticky top-0 z-20 border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/80">
      <Container
        size="xl"
        className="flex h-14 items-center justify-between gap-4"
      >
        <div className="flex min-w-0 items-center gap-3 md:gap-6">
          <PublicSidebar />
          <Link
            href={routes.home}
            className="inline-flex items-center gap-2 text-xs font-semibold tracking-tight text-foreground"
          >
            <span className="flex size-6 shrink-0 items-center justify-center bg-primary text-[11px] font-bold text-primary-foreground">
              SL
            </span>
            <span>{siteConfig.name}</span>
          </Link>

          <nav
            aria-label="Primary"
            className="hidden items-center gap-5 md:flex"
          >
            {navigation.public.map((item) => (
              <Link
                key={item.href}
                href={item.href}
                className="text-xs text-muted-foreground transition-colors hover:text-foreground"
              >
                {item.title}
              </Link>
            ))}
          </nav>
        </div>

        <div className="flex shrink-0 items-center gap-2">
          <ThemeToggle />
          <Button
            size="sm"
            nativeButton={false}
            render={
              <a href={`${siteConfig.accountUrl}${ACCOUNT_LOGIN_PATH}`} />
            }
          >
            Log in
          </Button>
        </div>
      </Container>
    </header>
  )
}
