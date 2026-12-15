"use client"

import { EmailLinkForm } from "@/components/shared"
import { changeEmail } from "../api/change-email"

export function ChangeEmailForm() {
  return (
    <EmailLinkForm
      label="New email address"
      submitLabel="Verify new address"
      successMessage="Check the new inbox. Your current address stays active until you confirm the change."
      onSend={changeEmail}
    />
  )
}
