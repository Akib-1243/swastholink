import { Container } from "@swastholink/ui/components/container"
import type { ReactNode } from "react"
import { RouteTabs, type RouteTab } from "@/components/navigation/route-tabs"

/** The frame of a workspace section: its width and its tabs. */
export function WorkspaceSection({
  label,
  tabs,
  children,
}: {
  readonly label: string
  readonly tabs?: readonly RouteTab[]
  readonly children: ReactNode
}) {
  return (
    <Container padding="none" className="space-y-6">
      {tabs ? <RouteTabs label={label} tabs={tabs} /> : null}
      {children}
    </Container>
  )
}
