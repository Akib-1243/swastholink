"use client"

import { Card, CardContent } from "@swastholink/ui/components/card"
import { useCurrentAccount } from "@/hooks/use-current-account"
import { AccountActions } from "./account-actions"

/**
 * Booking and connecting happen after sign-in, never on the public site.
 * Account's return address only accepts Account paths, so none is sent.
 * A signed-in visitor is sent on to the portal instead of being asked to sign in again.
 */
export function AccountCtaCard({
  title = "Sign in to book or connect",
  description = "Use your SwasthoLink account to book, message a provider or share your records with consent.",
}: {
  readonly title?: string
  readonly description?: string
}) {
  const { data: account } = useCurrentAccount()
  const signedIn = Boolean(account)

  return (
    <Card size="sm">
      <CardContent className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div className="space-y-1">
          <h2 className="text-base font-medium text-foreground">
            {signedIn ? "Book or connect from your portal" : title}
          </h2>
          <p className="text-sm text-muted-foreground">
            {signedIn
              ? "You are signed in. Book, message a provider or share your records with consent from your patient portal."
              : description}
          </p>
        </div>
        <div className="flex shrink-0 flex-wrap gap-2">
          <AccountActions />
        </div>
      </CardContent>
    </Card>
  )
}
