import * as React from "react"
import { cn } from "cn"

/** Soft tonal container that holds elevated `FeedCard` items. */
function Feed({ className, ...props }: React.ComponentProps<"div">) {
  return (
    <div
      data-slot="feed"
      className={cn(
        "flex flex-col gap-3 rounded-3xl bg-muted/50 p-4",
        className
      )}
      {...props}
    />
  )
}

/** Elevated, borderless card for feed updates that lifts on hover. */
function FeedCard({ className, ...props }: React.ComponentProps<"article">) {
  return (
    <article
      data-slot="feed-card"
      className={cn(
        "flex flex-col gap-3 rounded-3xl bg-card p-4 text-foreground shadow-sm shadow-foreground/5 transition ui-feedback duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/10 motion-reduce:transition-none",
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
      className={cn("text-base leading-7 text-foreground", className)}
      {...props}
    />
  )
}

function FeedCardMedia({ className, ...props }: React.ComponentProps<"div">) {
  return (
    <div
      data-slot="feed-card-media"
      className={cn("overflow-hidden rounded-2xl bg-muted", className)}
      {...props}
    />
  )
}

function FeedCardActions({ className, ...props }: React.ComponentProps<"div">) {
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
