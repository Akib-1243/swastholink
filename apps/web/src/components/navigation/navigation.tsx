import { routes } from "@/lib/routes"
import type { HrefNavigationItem } from "@swastholink/ui/lib/navigation"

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
} as const satisfies Record<string, readonly NavigationItem[]>

export type Navigation = typeof navigation
