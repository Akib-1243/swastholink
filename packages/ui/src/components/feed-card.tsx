import * as React from "react"
import { cn } from "cn"

/**
 * Soft tonal container (`surface-feed`) that holds elevated `FeedCard` items.
 */
function Feed({ className, ...props }: React.ComponentProps<"div">) {
  return (
    <div
      data-slot="feed"
      className={cn(
        "flex flex-col gap-3 rounded-md bg-surface-feed p-4",
        className
      )}
      {...props}
    />
  )
}

/**
 * Elevated Material card for feed updates (author row, body, media, actions).
 */
function FeedCard({ className, ...props }: React.ComponentProps<"article">) {
  return (
    <article
      data-slot="feed-card"
      className={cn(
        "flex flex-col gap-3 rounded-md border border-outline-variant bg-surface-raised p-4 text-ink transition-[box-shadow,transform] duration-(--dur-medium) ease-(--ease-standard)",
        className
      )}
      {...props}
    />
  )
}

function FeedCardHeader({ className, ...props }: React.ComponentProps<"div">) {
  return (
    <div
      data-slot="feed-card-header"
      className={cn("flex items-center gap-3", className)}
      {...props}
    />
  )
}

function FeedCardBody({ className, ...props }: React.ComponentProps<"div">) {
  return (
    <div
      data-slot="feed-card-body"
      className={cn("body-lg text-ink", className)}
      {...props}
    />
  )
}

function FeedCardMedia({ className, ...props }: React.ComponentProps<"div">) {
  return (
    <div
      data-slot="feed-card-media"
      className={cn(
        "overflow-hidden rounded-md border border-outline-variant",
        className
      )}
      {...props}
    />
  )
}

function FeedCardActions({
  className,
  ...props
}: React.ComponentProps<"div">) {
  return (
    <div
      data-slot="feed-card-actions"
      className={cn("flex flex-wrap items-center gap-1 pt-1", className)}
      {...props}
    />
  )
}

export {
  Feed,
  FeedCard,
  FeedCardHeader,
  FeedCardBody,
  FeedCardMedia,
  FeedCardActions,
}
