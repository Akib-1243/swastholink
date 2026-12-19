"use client"

import { OnboardingBoard } from "./onboarding-board"
import type { OnboardingBoardConfig } from "../types/records"

const CONFIG: OnboardingBoardConfig = {
  resource: "memberships/invitations/received",
  title: "Invitations",
  singular: "invitation",
  statusField: "status",
  statusOptions: ["pending", "accepted", "declined", "revoked", "expired"],
  readOnly: true,
}

export function InvitationsView() {
  return <OnboardingBoard config={CONFIG} />
}
