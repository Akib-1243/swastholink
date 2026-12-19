import { BrandLockup } from "@swastholink/ui/components/brand"
import { Container } from "@swastholink/ui/components/container"
import Link from "next/link"
import { routes } from "@/lib/routes"
import { navigation } from "@/config/navigation"
import { siteConfig } from "@/config/site"

export function PublicFooter() {
  return (
    <footer className="mt-12 rounded-t-3xl bg-muted/40">
      <Container
        size="xl"
        className="flex flex-col gap-6 py-8 md:flex-row md:items-start md:justify-between"
      >
        <div className="flex flex-col gap-3">
          <Link
            href={routes.home}
            className="inline-flex min-w-0 items-center rounded-lg outline-none focus-visible:ring-3 focus-visible:ring-ring/50"
          >
            <BrandLockup
              brand={siteConfig.name}
              tagline="Healthcare, connected."
            />
          </Link>
          <p className="max-w-sm text-xs text-muted-foreground">
            {siteConfig.description}
          </p>
        </div>

        <nav
          aria-label="Footer"
          className="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-muted-foreground"
        >
          {navigation.footer.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              className="rounded-sm underline-offset-4 outline-none hover:text-foreground hover:underline focus-visible:ring-3 focus-visible:ring-ring/50"
            >
              {item.title}
            </Link>
          ))}
        </nav>
      </Container>

      <Container size="xl" className="pb-8">
        <p className="pt-2 text-xs text-muted-foreground">
          © {new Date().getFullYear()} {siteConfig.name}. All rights reserved.
        </p>
      </Container>
    </footer>
  )
}
