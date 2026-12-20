import { Badge } from "./badge"
import { Button } from "./button"
import { Card } from "./card"
import { EmptyState } from "./empty-state"
import { icons, type IconName } from "../icons"
import { cn } from "../lib/utils"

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

const time = new Intl.DateTimeFormat("en-GB", {
  hour: "2-digit",
  minute: "2-digit",
  timeZone: "Asia/Dhaka",
})
const dayKey = new Intl.DateTimeFormat("en-CA", { timeZone: "Asia/Dhaka" })
const dayLabel = new Intl.DateTimeFormat("en-GB", {
  weekday: "long",
  day: "numeric",
  month: "long",
  timeZone: "Asia/Dhaka",
})

const categoryIcon: Record<string, IconName> = {
  appointments: "calendar",
  results: "flask",
  billing: "wallet",
  care: "heart",
  security: "shield",
  news: "sparkles",
}

/** "Today", "Yesterday" or the date, in Dhaka. */
function groupName(value: string): string {
  const key = dayKey.format(new Date(value))
  const today = new Date()
  if (key === dayKey.format(today)) return "Today"
  if (key === dayKey.format(new Date(today.getTime() - 86_400_000)))
    return "Yesterday"
  return dayLabel.format(new Date(value))
}

/** Notifications grouped by day, unread ones marked, each with its kind's icon. */
export function MessageInbox({
  items,
  page,
  totalPages,
  pendingId,
  onRead,
  onPage,
}: InboxProps) {
  const groups = new Map<string, Message[]>()
  for (const item of items) {
    const name = groupName(item.createdAt)
    groups.set(name, [...(groups.get(name) ?? []), item])
  }
  const unread = items.filter((item) => !item.readAt).length

  return (
    <div className="space-y-5">
      {items.length === 0 ? (
        <EmptyState
          icon="bell"
          title="No notifications"
          description="Reminders, results and changes will appear here."
        />
      ) : (
        <>
          <p className="text-sm text-muted-foreground">
            <span className="font-semibold text-foreground">{unread}</span>{" "}
            unread on this page
          </p>
          {[...groups.entries()].map(([name, list]) => (
            <section key={name} className="space-y-2">
              <h2 className="text-sm font-semibold text-muted-foreground">
                {name}
              </h2>
              <Card className="gap-0 divide-y py-0">
                <ul className="divide-y">
                  {list.map((item) => {
                    const Icon = icons[categoryIcon[item.category] ?? "bell"]
                    return (
                      <li
                        key={item.id}
                        className={cn(
                          "flex gap-3 p-4",
                          !item.readAt && "bg-primary/5"
                        )}
                      >
                        <span className="relative flex size-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                          <Icon className="size-5" aria-hidden="true" />
                          {!item.readAt ? (
                            <span
                              className="absolute -top-0.5 -right-0.5 size-2.5 rounded-full bg-primary ring-2 ring-background"
                              aria-hidden="true"
                            />
                          ) : null}
                        </span>
                        <div className="min-w-0 flex-1 space-y-1">
                          <div className="flex flex-wrap items-baseline justify-between gap-2">
                            <h3
                              className={cn(
                                "break-words",
                                item.readAt ? "font-medium" : "font-semibold"
                              )}
                            >
                              {item.title}
                              {item.readAt ? null : (
                                <span className="sr-only">, unread</span>
                              )}
                            </h3>
                            <time
                              dateTime={item.createdAt}
                              className="text-xs text-muted-foreground tabular-nums"
                            >
                              {time.format(new Date(item.createdAt))}
                            </time>
                          </div>
                          <p className="text-sm leading-relaxed break-words whitespace-pre-line text-muted-foreground">
                            {item.body}
                          </p>
                          <div className="flex flex-wrap items-center gap-2 pt-1">
                            <Badge variant="outline" className="capitalize">
                              {item.category}
                            </Badge>
                            {item.readAt ? (
                              <span className="text-xs text-muted-foreground">
                                Read
                              </span>
                            ) : null}
                            {!item.readAt ? (
                              <Button
                                size="sm"
                                variant="ghost"
                                className="min-h-11 sm:min-h-8"
                                disabled={pendingId !== undefined}
                                onClick={() => onRead(item.id)}
                                aria-label={"Mark as read: " + item.title}
                              >
                                <icons.check aria-hidden="true" />
                                {pendingId === item.id
                                  ? "Marking…"
                                  : "Mark as read"}
                              </Button>
                            ) : null}
                          </div>
                        </div>
                      </li>
                    )
                  })}
                </ul>
              </Card>
            </section>
          ))}
        </>
      )}
      {page > 1 || totalPages > 1 ? (
        <nav
          aria-label="Notification pages"
          className="flex flex-wrap items-center gap-3 rounded-xl border border-border/70 bg-muted/20 p-3 sm:p-4"
        >
          <Button
            className="min-h-11 sm:min-h-8"
            size="sm"
            variant="outline"
            disabled={page <= 1}
            onClick={() => onPage(page - 1)}
          >
            Previous
          </Button>
          <span className="text-sm text-muted-foreground">
            Page {page} of {totalPages}
          </span>
          <Button
            className="min-h-11 sm:min-h-8"
            size="sm"
            variant="outline"
            disabled={page >= totalPages}
            onClick={() => onPage(page + 1)}
          >
            Next
          </Button>
        </nav>
      ) : null}
    </div>
  )
}
