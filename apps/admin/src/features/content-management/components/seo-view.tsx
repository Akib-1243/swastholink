"use client"

import { ContentManagementBoard } from "./content-management-board"
import type { ContentManagementBoardConfig } from "../types/content-management-records"

const CONFIG: ContentManagementBoardConfig = {
  resource: "content-management/seo",
  title: "SEO",
  singular: "SEO record",
  statusField: "status",
  statusOptions: ["draft", "published"],
}

/** SEO: a register read from the admin API. */
export function ContentSeoView() {
  return <ContentManagementBoard config={CONFIG} />
}
