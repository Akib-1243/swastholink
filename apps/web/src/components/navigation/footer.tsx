import { BrandLockup } from "@swastholink/ui/components/brand"
import { Container } from "@swastholink/ui/components/container"
import Link from "next/link"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

export function PublicFooter() {
  return (
    <footer className="border-t bg-background">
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
          <Link
            href={routes.public.about}
            className="underline-offset-4 hover:text-foreground hover:underline"
          >
            About
          </Link>
          <Link
            href={routes.public.contact}
            className="underline-offset-4 hover:text-foreground hover:underline"
          >
            Contact
          </Link>
          <Link
            href={routes.public.specialties}
            className="underline-offset-4 hover:text-foreground hover:underline"
          >
            Specialties
          </Link>
          <Link
            href={routes.public.laboratories}
            className="underline-offset-4 hover:text-foreground hover:underline"
          >
            Laboratories
          </Link>
          <Link
            href={routes.public.terms}
            className="underline-offset-4 hover:text-foreground hover:underline"
          >
            Terms
          </Link>
          <Link
            href={routes.public.privacy}
            className="underline-offset-4 hover:text-foreground hover:underline"
          >
            Privacy
          </Link>
        </nav>
      </Container>

      <Container size="xl" className="pb-8">
        <p className="border-t pt-4 text-xs text-muted-foreground">
          © {new Date().getFullYear()} {siteConfig.name}. All rights reserved.
        </p>
      </Container>
    </footer>
  )
}
