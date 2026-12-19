import type { ReactNode } from "react"
import { AccountShell } from "@/components/layout/account-shell"
import { requireAuth } from "@/lib/auth/require-auth"
import { getReturnPath } from "@/lib/auth/return-path"
import { routes } from "@/lib/routes"

export const dynamic = "force-dynamic"

export default async function AccountLayout({
  children,
}: {
  readonly children: ReactNode
}) {
  const session = await requireAuth(
    await getReturnPath(routes.account.overview)
  )
  const primaryRole =
    session.identity.participations[0]?.type ?? "account_holder"

  return (
    <AccountShell
      user={{
        name: session.identity.displayName,
        email: session.identity.email,
        phoneNumber: null,
        image: null,
        role: primaryRole,
      }}
    >
      {children}
    </AccountShell>
  )
}
