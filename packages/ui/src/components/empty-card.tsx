import { Card, CardContent } from "./card"
import type { ReactNode } from "react"

export function EmptyCard({
  message,
  action,
}: {
  readonly message: string
  readonly action?: ReactNode
}) {
  return (
    <Card>
      <CardContent className="py-10 text-center text-sm text-muted-foreground">
        <p>{message}</p>
        {action ? <div className="mt-4">{action}</div> : null}
      </CardContent>
    </Card>
  )
}
