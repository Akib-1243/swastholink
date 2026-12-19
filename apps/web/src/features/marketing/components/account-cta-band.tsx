"use client"

import type { ComponentProps } from "react"
import { useCurrentAccount } from "@/hooks/use-current-account"
import { CtaBand } from "./cta-band"

type CtaBandProps = ComponentProps<typeof CtaBand>

/**
 * A closing band that invites a visitor to create an account, and points a
 * signed-in visitor to where they work instead. Shows the visitor band while
 * the session check is loading.
 */
export function AccountCtaBand({
  visitor,
  signedIn,
}: {
  readonly visitor: CtaBandProps
  readonly signedIn: CtaBandProps
}) {
  const { data: account } = useCurrentAccount()
  return <CtaBand {...(account ? signedIn : visitor)} />
}
