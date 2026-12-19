"use client"

import { CareRecordPanel } from "./record-panel"
import type { CareAction } from "../types/records"

const ACTIONS: readonly CareAction[] = []

export function CareEpisodeDetailView() {
  return (
    <CareRecordPanel
      resource="care-delivery/care-episodes"
      singular="episode"
      statusField="status"
      titleField=""
      detailBase="/care/episodes"
      actions={ACTIONS}
    />
  )
}
