import { Badge } from "./badge"
import { Button } from "./button"
import { Card, CardContent, CardHeader, CardTitle } from "./card"
import { EmptyState } from "./empty-state"

type Message = {
  readonly id: string
  readonly title: string
  readonly body: string
  readonly category: string
  readonly createdAt: string
  readonly readAt: string | null
}

type InboxProps = {
  readonly items: readonly Message[]
  readonly page: number
  readonly totalPages: number
  readonly pendingId?: string
  readonly onRead: (id: string) => void
  readonly onPage: (page: number) => void
}

const date = new Intl.DateTimeFormat("en-GB", {
  dateStyle: "medium",
  timeStyle: "short",
  timeZone: "Asia/Dhaka",
})

export function MessageInbox({
  items, page, totalPages, pendingId, onRead, onPage,
}: InboxProps) {
  return (
    <div className="space-y-4">
      {items.length === 0 ? (
        <EmptyState icon="file-text" title="No notifications" description="Your notifications will appear here." />
      ) : (
        <ul className="space-y-3">
          {items.map((item) => (
            <li key={item.id}>
              <Card size="sm">
                <CardHeader>
                  <CardTitle><h2>{item.title}</h2></CardTitle>
                  <p className="text-sm text-muted-foreground">
                    <time dateTime={item.createdAt}>{date.format(new Date(item.createdAt))}</time>
                  </p>
                </CardHeader>
                <CardContent className="space-y-3">
                  <div className="flex flex-wrap items-start gap-2">
                    <Badge variant="outline" className="capitalize">{item.category}</Badge>
                    <Badge variant={item.readAt ? "secondary" : "default"}>
                      {item.readAt ? "Read" : "Unread"}
                    </Badge>
                  </div>
                  <p className="text-sm whitespace-pre-line break-words">{item.body}</p>
                  {!item.readAt ? (
                    <Button
                      size="sm"
                      variant="outline"
                      disabled={pendingId !== undefined}
                      onClick={() => onRead(item.id)}
                      aria-label={"Mark as read: " + item.title}
                    >
                      {pendingId === item.id ? "Marking as read…" : "Mark as read"}
                    </Button>
                  ) : null}
                </CardContent>
              </Card>
            </li>
          ))}
        </ul>
      )}
      {page > 1 || totalPages > 1 ? (
        <nav aria-label="Notification pages" className="flex flex-wrap items-center gap-3">
          <Button size="sm" variant="outline" disabled={page <= 1} onClick={() => onPage(page - 1)}>
            Previous
          </Button>
          <span className="text-sm text-muted-foreground">Page {page} of {totalPages}</span>
          <Button size="sm" variant="outline" disabled={page >= totalPages} onClick={() => onPage(page + 1)}>
            Next
          </Button>
        </nav>
      ) : null}
    </div>
  )
}
