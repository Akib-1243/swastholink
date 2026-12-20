"use client"

import { ContentManagementBoard } from "./content-management-board"
import type { ContentManagementBoardConfig } from "../types/content-management-records"

const CONFIG: ContentManagementBoardConfig = {
  resource: "content-management/pages/job-openings",
  title: "Job openings",
  singular: "job opening",
  titleField: "title",
  statusField: "publicationStatus",
  statusOptions: ["draft", "published", "closed"],
  actions: [
    { label: "Publish", verb: "publish", when: ["draft"] },
    {
      label: "Close",
      verb: "close",
      tone: "destructive",
      when: ["draft", "published"],
      confirm:
        "Close this role? It leaves the careers page and cannot be reopened.",
    },
  ],
}

/** Open roles on the careers page: publish, then close when filled. */
export function ContentJobOpeningsView() {
  return <ContentManagementBoard config={CONFIG} />
}
