import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function ServiceOperationsLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped

  return (
    <WorkspaceSection
      label="Service operations"
      tabs={[
        { label: "Offerings", href: section.offerings.index(workspaceId) },
        { label: "Listings", href: section.listings.index(workspaceId) },
        { label: "Packages", href: section.packages(workspaceId) },
        { label: "Availability", href: section.availability(workspaceId) },
        { label: "Bookings", href: section.bookings.index(workspaceId) },
        { label: "Reservations", href: section.reservations(workspaceId) },
        { label: "Orders", href: section.orders.index(workspaceId) },
        { label: "Fulfillment", href: section.fulfillment(workspaceId) },
        { label: "Promotions", href: section.promotions(workspaceId) },
        { label: "Reviews", href: section.reviews(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
