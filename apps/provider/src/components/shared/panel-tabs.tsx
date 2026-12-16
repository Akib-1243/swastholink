import {
  Tabs,
  TabsContent,
  TabsList,
  TabsTrigger,
} from "@swastholink/ui/components/tabs"
import type { ReactNode } from "react"

/** Panels on one page; the first one is open at the start. */
export function PanelTabs({
  panels,
}: {
  readonly panels: readonly {
    readonly label: string
    readonly content: ReactNode
  }[]
}) {
  return (
    <Tabs defaultValue={panels[0]?.label} className="gap-5">
      <TabsList className="max-w-full [scrollbar-width:none] justify-start overflow-x-auto">
        {panels.map(({ label }) => (
          <TabsTrigger key={label} value={label}>
            {label}
          </TabsTrigger>
        ))}
      </TabsList>
      {panels.map(({ label, content }) => (
        <TabsContent key={label} value={label}>
          {content}
        </TabsContent>
      ))}
    </Tabs>
  )
}
