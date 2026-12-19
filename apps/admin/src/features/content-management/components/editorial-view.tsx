"use client"

import { ContentManagementBoard } from "./content-management-board"
import type { ContentManagementBoardConfig } from "../types/content-management-records"

const CONFIG: ContentManagementBoardConfig = {
  resource: "content-management/articles",
  title: "Editorial",
  singular: "article",
  statusField: "status",
  statusOptions: ["draft", "published", "archived"],
}

/** Editorial: a register read from the admin API. */
export function ContentEditorialView() {
  return <ContentManagementBoard config={CONFIG} />
}
