"use client"

import { EmailLinkForm } from "@/components/shared"
import { useChangeEmail } from "../hooks/use-change-email"

export function ChangeEmailForm() {
  const { mutateAsync: changeEmail } = useChangeEmail()

  return (
    <EmailLinkForm
      label="New email address"
      submitLabel="Verify new address"
      successMessage="Check the new inbox. Your current address stays active until you confirm the change."
      onSend={(email, password) => changeEmail({ email, password })}
    />
  )
}
