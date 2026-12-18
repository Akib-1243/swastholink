import type { HrefNavigationItem } from "@swastholink/ui/lib/navigation"
import { routes } from "./routes"

export type NavigationItem = HrefNavigationItem

/**
 * Navigation groups rendered by the public header and footer.
 */
export const navigation = {
  public: [
    { title: "Organizations", href: routes.discovery.organizations },
    { title: "Professionals", href: routes.discovery.professionals },
    { title: "Services", href: routes.discovery.services },
    { title: "Specialties", href: routes.discovery.specialties },
    { title: "Tests", href: routes.discovery.tests },
    { title: "Packages", href: routes.discovery.packages },
  ],
  // News stays out of the footer until articles are published.
  footer: [
    { title: "About", href: routes.public.about },
    { title: "How It Works", href: routes.public.howItWorks },
    { title: "Partners", href: routes.public.partners },
    { title: "Careers", href: routes.public.careers },
    { title: "Help", href: routes.public.help },
    { title: "FAQ", href: routes.public.faq },
    { title: "Contact", href: routes.public.contact },
    { title: "Terms", href: routes.public.terms },
    { title: "Privacy", href: routes.public.privacy },
    { title: "Cookies", href: routes.public.cookies },
  ],
} as const satisfies Record<string, readonly NavigationItem[]>

export type Navigation = typeof navigation
