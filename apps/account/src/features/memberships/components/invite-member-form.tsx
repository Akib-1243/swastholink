"use client"

import { EmailLinkForm } from "@/components/shared"
import { useInviteMember } from "../hooks/use-invite-member"

export function InviteMemberForm({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  const { mutateAsync: inviteMember } = useInviteMember()

  return (
    <EmailLinkForm
      label="Invite by email"
      submitLabel="Send invitation"
      successMessage="Invitation sent. The link expires in seven days."
      onSend={(email, password) =>
        inviteMember({ workspaceId, email, password })
      }
    />
  )
}
