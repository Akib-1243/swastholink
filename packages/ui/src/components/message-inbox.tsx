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
    <div className="space-y-5">
      {items.length === 0 ? (
        <EmptyState icon="file-text" title="No notifications" description="Your notifications will appear here." />
      ) : (
        <ul className="space-y-4">
          {items.map((item) => (
            <li key={item.id}>
              <Card
                size="sm"
                className="border border-border/70 bg-card/95 shadow-sm transition-shadow duration-200 hover:shadow-md"
              >
                <CardHeader className="gap-2">
                  <CardTitle className="text-base leading-snug">
                    <h2 className="break-words font-semibold">{item.title}</h2>
                  </CardTitle>
                  <p className="text-xs text-muted-foreground sm:text-sm">
                    <time dateTime={item.createdAt}>{date.format(new Date(item.createdAt))}</time>
                  </p>
                </CardHeader>
                <CardContent className="space-y-4">
                  <div className="flex flex-wrap items-start gap-2">
                    <Badge variant="outline" className="capitalize">{item.category}</Badge>
                    <Badge variant={item.readAt ? "secondary" : "default"}>
                      {item.readAt ? "Read" : "Unread"}
                    </Badge>
                  </div>
                  <p className="break-words text-sm leading-relaxed whitespace-pre-line">{item.body}</p>
                  {!item.readAt ? (
                    <Button
                      size="sm"
                      variant="outline"
                      className="min-h-11 w-full sm:min-h-8 sm:w-auto"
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
        <nav aria-label="Notification pages" className="flex flex-wrap items-center gap-3 rounded-xl border border-border/70 bg-muted/20 p-3 sm:p-4">
          <Button className="min-h-11 sm:min-h-8" size="sm" variant="outline" disabled={page <= 1} onClick={() => onPage(page - 1)}>
            Previous
          </Button>
          <span className="text-sm text-muted-foreground">Page {page} of {totalPages}</span>
          <Button className="min-h-11 sm:min-h-8" size="sm" variant="outline" disabled={page >= totalPages} onClick={() => onPage(page + 1)}>
            Next
          </Button>
        </nav>
      ) : null}
    </div>
  )
}
