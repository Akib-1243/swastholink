"use client"

import {
  ACCOUNT_LOGIN_PATH,
  ACCOUNT_REGISTER_PATH,
} from "@swastholink/api-client"
import { Button, ButtonLink } from "@swastholink/ui/components/button"
import { siteConfig } from "@/config/site"
import { accountOverviewUrl } from "@/components/marketing/account-links"
import { useCurrentAccount, useSignOut } from "@/hooks/use-current-account"

/** Sign-in links for visitors; account link and sign out once Laravel reports a session. */
export function AccountMenu() {
  const { data: account } = useCurrentAccount()
  const signOut = useSignOut()

  if (account) {
    return (
      <>
        <ButtonLink variant="outline" size="sm" href={accountOverviewUrl}>
          My account
        </ButtonLink>
        <Button
          loading={signOut.isPending}
          variant="destructive"
          size="sm"
          disabled={signOut.isPending}
          onClick={() => signOut.mutate()}
        >
          {signOut.isPending ? "Signing out..." : "Sign out"}
        </Button>
        {signOut.isError ? (
          <span role="alert" className="text-xs text-destructive">
            Sign-out failed. Retry.
          </span>
        ) : null}
      </>
    )
  }

  return (
    <>
      <ButtonLink
        variant="outline"
        size="sm"
        href={`${siteConfig.accountUrl}${ACCOUNT_LOGIN_PATH}`}
        rel="noopener noreferrer"
      >
        Log in
      </ButtonLink>
      <ButtonLink
        size="sm"
        href={`${siteConfig.accountUrl}${ACCOUNT_REGISTER_PATH}`}
        rel="noopener noreferrer"
        className="hidden xl:inline-flex"
      >
        Get started
      </ButtonLink>
    </>
  )
}
