import type { AccountIdentity } from "@swastholink/contracts"
import type { ReactNode } from "react"

export function UserRow({
  user,
  children,
}: {
  readonly user: AccountIdentity
  /** Actions for this user. */
  readonly children?: ReactNode
}) {
  return (
    <li className="flex flex-wrap items-center justify-between gap-3 py-4 text-sm">
      <div>
        <strong>{user.name}</strong> · {user.status}
        <p className="break-all text-muted-foreground">{user.email}</p>
      </div>
      {children}
    </li>
  )
}
