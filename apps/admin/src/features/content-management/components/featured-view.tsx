"use client"

import { ContentManagementBoard } from "./content-management-board"
import type { ContentManagementBoardConfig } from "../types/content-management-records"

const CONFIG: ContentManagementBoardConfig = {
  resource: "content-management/featured-content",
  title: "Featured providers",
  singular: "featured item",
  statusField: "status",
  statusOptions: ["draft", "published", "archived"],
}

/** Featured Providers: a register read from the admin API. */
export function ContentFeaturedProvidersView() {
  return <ContentManagementBoard config={CONFIG} />
}
