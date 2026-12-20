"use client"

import { ContentManagementBoard } from "./content-management-board"
import type { ContentManagementBoardConfig } from "../types/content-management-records"

const CONFIG: ContentManagementBoardConfig = {
  resource: "content-management/pages",
  title: "Pages",
  singular: "page",
  titleField: "title",
  statusField: "publicationStatus",
  statusOptions: ["draft", "in_review", "published", "archived"],
  actions: [
    { label: "Publish", verb: "publish", when: ["draft", "in_review"] },
    { label: "Unpublish", verb: "unpublish", when: ["published"] },
    {
      label: "Archive",
      verb: "archive",
      tone: "destructive",
      when: ["draft", "in_review", "published"],
      confirm: "Archive this page? It leaves the public site for good.",
    },
  ],
}

/** Help, FAQ, legal and partner pages shown on the public site. */
export function ContentPagesView() {
  return <ContentManagementBoard config={CONFIG} />
}
