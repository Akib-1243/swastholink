import { StatusBanner } from "@swastholink/ui/components/status-banner"
import type { EmailVerificationStatus } from "../types/email-verification"

export function EmailVerificationNotice({
  status,
  message,
}: {
  readonly status: EmailVerificationStatus
  readonly message: string | null
}) {
  switch (status) {
    case "verifying":
      return <StatusBanner tone="info" title="Verifying your email link..." />
    case "verified":
      return (
        <StatusBanner
          tone="success"
          title="Email verified"
          description={message ?? undefined}
        />
      )
    case "resent":
      return (
        <StatusBanner
          tone="info"
          title="Verification link sent"
          description={message ?? undefined}
        />
      )
    case "error":
      return message ? <StatusBanner tone="error" title={message} /> : null
    case "idle":
      return null
  }
}
