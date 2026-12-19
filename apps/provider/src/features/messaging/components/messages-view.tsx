"use client"

import { MessagingBoard } from "./messaging-board"
import type { MessagingBoardConfig } from "../types/records"

const CONFIG: MessagingBoardConfig = {
  resource: "shared-services/messaging",
  title: "Messages",
  singular: "conversation",
  titleField: "subject",
  statusField: "status",
  statusOptions: ["open", "closed", "archived"],
  detailBase: "/messages",
}

export function MessagesView() {
  return <MessagingBoard config={CONFIG} />
}
