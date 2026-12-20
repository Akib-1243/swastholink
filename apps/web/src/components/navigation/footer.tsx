import { BrandLockup } from "@swastholink/ui/components/brand"
import { Container } from "@swastholink/ui/components/container"
import Link from "next/link"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

interface FooterLink {
  readonly title: string
  readonly href: string
}

// News stays out of the footer until articles are published.
const footerGroups: readonly {
  readonly title: string
  readonly links: readonly FooterLink[]
}[] = [
  {
    title: "For patients",
    links: [
      { title: "Find a doctor", href: routes.discovery.professionals },
      { title: "Hospitals and clinics", href: routes.discovery.organizations },
      { title: "Lab tests", href: routes.discovery.tests },
      { title: "Health packages", href: routes.discovery.packages },
    ],
  },
  {
    title: "For providers",
    links: [
      { title: "Join as a doctor", href: routes.public.partners },
      { title: "List your organization", href: routes.public.partners },
      { title: "Provider sign in", href: siteConfig.providerUrl },
    ],
  },
  {
    title: siteConfig.name,
    links: [
      { title: "About", href: routes.public.about },
      { title: "How it works", href: routes.public.howItWorks },
      { title: "Careers", href: routes.public.careers },
      { title: "Contact", href: routes.public.contact },
    ],
  },
  {
    title: "Help",
    links: [
      { title: "Help centre", href: routes.public.help },
      { title: "FAQ", href: routes.public.faq },
      { title: "Privacy", href: routes.public.privacy },
      { title: "Terms", href: routes.public.terms },
      { title: "Cookies", href: routes.public.cookies },
    ],
  },
]

const linkClass =
  "rounded-sm text-sm text-muted-foreground underline-offset-4 outline-none hover:text-foreground hover:underline focus-visible:ring-3 focus-visible:ring-ring/50"

export function PublicFooter() {
  return (
    <footer className="bg-muted">
      <Container size="xl" className="flex flex-col gap-8 py-12 lg:flex-row">
        <div className="flex flex-col gap-3 lg:w-64 lg:shrink-0">
          <Link
            href={routes.home}
            className="inline-flex min-w-0 items-center rounded-lg outline-none focus-visible:ring-3 focus-visible:ring-ring/50"
          >
            <BrandLockup
              brand={siteConfig.name}
              tagline="Healthcare, connected."
            />
          </Link>
          <p className="max-w-xs text-sm text-muted-foreground">
            Your health, connected. Your care, simplified.
          </p>
        </div>

        <nav
          aria-label="Footer"
          className="grid flex-1 grid-cols-2 gap-8 md:grid-cols-4"
        >
          {footerGroups.map((group) => (
            <div key={group.title} className="flex flex-col gap-2">
              <h2 className="text-sm font-medium text-foreground">
                {group.title}
              </h2>
              <ul className="flex flex-col gap-2">
                {group.links.map((link) => (
                  <li key={link.title}>
                    <Link href={link.href} className={linkClass}>
                      {link.title}
                    </Link>
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </nav>
      </Container>

      <Container size="xl" className="pb-8">
        <div className="flex flex-wrap gap-x-6 gap-y-2 border-t pt-4 text-xs text-muted-foreground">
          <span>
            © {new Date().getFullYear()} {siteConfig.name}
          </span>
          <span>English</span>
          <span className="sm:ml-auto">Not for emergencies. Call 999.</span>
        </div>
      </Container>
    </footer>
  )
}
