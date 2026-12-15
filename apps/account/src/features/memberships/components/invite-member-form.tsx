"use client"

import { EmailLinkForm } from "@/components/shared"
import { inviteMember } from "../api/invite-member"

export function InviteMemberForm({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  return (
    <EmailLinkForm
      label="Invite by email"
      submitLabel="Send invitation"
      successMessage="Invitation sent. The link expires in seven days."
      onSend={(email, password) => inviteMember(workspaceId, email, password)}
    />
  )
}
