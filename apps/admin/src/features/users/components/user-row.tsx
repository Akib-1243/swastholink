import type { AccountIdentity } from "@swastholink/contracts"
import Link from "next/link"
import type { ReactNode } from "react"
import { routes } from "@/config/routes"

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
        <Link
          className="font-semibold underline-offset-4 hover:underline"
          href={routes.users.detail(user.id)}
        >
          {user.name}
        </Link>{" "}
        · {user.status}
        <p className="break-all text-muted-foreground">{user.email}</p>
      </div>
      {children}
    </li>
  )
}
