"use client"

import { ContentManagementBoard } from "./content-management-board"
import type { ContentManagementBoardConfig } from "../types/content-management-records"

const CONFIG: ContentManagementBoardConfig = {
  resource: "content-management/articles",
  title: "Editorial",
  singular: "article",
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
      confirm:
        "Archive this article? It leaves the public site for good and cannot be published again.",
    },
  ],
}

/** News and health articles: publish, take down, or archive for good. */
export function ContentEditorialView() {
  return <ContentManagementBoard config={CONFIG} />
}
