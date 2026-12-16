import { Container } from "@swastholink/ui/components/container"
import type { ReactNode } from "react"
import { RouteTabs, type RouteTab } from "@/components/navigation/route-tabs"
import { PreviewNotice } from "@/components/shared/preview-notice"

/** The frame of a workspace section: its width, its tabs and the preview notice. */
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
      <PreviewNotice />
      {children}
    </Container>
  )
}
