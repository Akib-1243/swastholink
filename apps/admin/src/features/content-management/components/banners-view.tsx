"use client"

import { ContentManagementBoard } from "./content-management-board"
import type { ContentManagementBoardConfig } from "../types/content-management-records"

const CONFIG: ContentManagementBoardConfig = {
  resource: "content-management/banners",
  title: "Banners",
  singular: "banner",
  statusField: "status",
  statusOptions: ["draft", "published", "archived"],
}

/** Banners: a register read from the admin API. */
export function ContentBannersView() {
  return <ContentManagementBoard config={CONFIG} />
}
