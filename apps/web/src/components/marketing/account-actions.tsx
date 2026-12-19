"use client"

import { ButtonLink } from "@swastholink/ui/components/button"
import { useCurrentAccount } from "@/hooks/use-current-account"
import {
  accountLoginUrl,
  accountOverviewUrl,
  accountRegisterUrl,
  portalDashboardUrl,
} from "./account-links"

/**
 * Sign-in links for a visitor; portal and account links once Laravel reports a
 * session. Shows the visitor links while the session check is loading.
 */
export function AccountActions({
  size,
  registerFirst = false,
}: {
  readonly size?: "sm" | "default" | "lg"
  readonly registerFirst?: boolean
}) {
  const { data: account } = useCurrentAccount()

  if (account) {
    return (
      <>
        <ButtonLink size={size} href={portalDashboardUrl}>
          Open my portal
        </ButtonLink>
        <ButtonLink size={size} variant="outline" href={accountOverviewUrl}>
          My account
        </ButtonLink>
      </>
    )
  }

  const signIn = (
    <ButtonLink
      key="sign-in"
      size={size}
      variant={registerFirst ? "outline" : "default"}
      href={accountLoginUrl}
    >
      Sign in
    </ButtonLink>
  )
  const register = (
    <ButtonLink
      key="register"
      size={size}
      variant={registerFirst ? "default" : "outline"}
      href={accountRegisterUrl}
    >
      Create an account
    </ButtonLink>
  )
  return <>{registerFirst ? [register, signIn] : [signIn, register]}</>
}
