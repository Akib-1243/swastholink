"use client"

import {
  Tabs,
  TabsContent,
  TabsList,
  TabsTrigger,
} from "@swastholink/ui/components/tabs"
import type { Audience, Step } from "../types/content"
import { StepList } from "./step-list"

/** One tab per audience, each with its numbered steps. */
export function AudienceStepList({
  tracks,
}: {
  readonly tracks: readonly {
    readonly audience: Audience
    readonly label: string
    readonly steps: readonly Step[]
  }[]
}) {
  return (
    <Tabs defaultValue={tracks[0]?.audience}>
      <TabsList aria-label="Who you are">
        {tracks.map((track) => (
          <TabsTrigger key={track.audience} value={track.audience}>
            {track.label}
          </TabsTrigger>
        ))}
      </TabsList>
      {tracks.map((track) => (
        <TabsContent
          key={track.audience}
          value={track.audience}
          className="pt-4"
        >
          <StepList steps={track.steps} />
        </TabsContent>
      ))}
    </Tabs>
  )
}
