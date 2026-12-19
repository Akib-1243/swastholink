import type { AccountPersonDetails } from "@swastholink/contracts"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { ReactNode } from "react"
import { Detail } from "@/components/shared"
import { formatDate, readable } from "@/lib/format"

export function UserSummaryCard({
  user,
  action,
}: {
  readonly user: AccountPersonDetails
  readonly action: ReactNode
}) {
  return (
    <Card className="rounded-3xl">
      <CardHeader className="flex flex-row flex-wrap items-center justify-between gap-3">
        <div className="min-w-0">
          <CardTitle>
            <h2>{user.name}</h2>
          </CardTitle>
          <CardDescription className="break-all">{user.email}</CardDescription>
        </div>
        {action}
      </CardHeader>
      <CardContent>
        <dl className="grid gap-3 text-sm sm:grid-cols-3">
          <Detail label="Status" value={user.status} />
          <Detail
            label="Email verified"
            value={user.emailVerified ? "Yes" : "No"}
          />
          <Detail
            label="Uses SwasthoLink as"
            value={user.participations.map(readable).join(", ") || "None"}
          />
          <Detail label="Created" value={formatDate(user.createdAt)} />
          <Detail label="Account ID" value={user.id} />
        </dl>
      </CardContent>
    </Card>
  )
}
