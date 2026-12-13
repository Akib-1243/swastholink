import { Container } from "@swastholink/ui/components/container"
import Link from "next/link"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

export function PublicFooter() {
  return (
    <footer className="border-t bg-background">
      <Container
        size="xl"
        className="flex flex-wrap items-center justify-between gap-4 py-6 text-xs text-muted-foreground"
      >
        <span>
          © {new Date().getFullYear()} {siteConfig.name}. All rights reserved.
        </span>
        <nav aria-label="Footer" className="flex flex-wrap items-center gap-4">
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
    </footer>
  )
}
