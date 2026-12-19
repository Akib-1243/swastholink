"use client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { useState } from "react"
import Link from "next/link"
import {
  Button,
  buttonVariants,
} from "@swastholink/ui/components/button"
import { cn } from "@swastholink/ui/lib/utils"
import { useTask, useTasks } from "../hooks/use-tasks"

function Detail({ id }: { id: string }) {
  const task = useTask(id)
  if (task.isPending)
    return (
      <p
        role="status"
        className="rounded-lg bg-muted/40 p-3 text-sm text-muted-foreground"
      >
        Checking access…
      </p>
    )
  if (task.isError)
    return (
      <p
        role="alert"
        className="rounded-lg bg-destructive/5 p-3 text-sm text-destructive"
      >
        This task is no longer available.
      </p>
    )
  return (
    <div className="space-y-3 rounded-xl border border-border/70 bg-muted/30 p-4">
      <p className="text-sm font-medium">
        Approved · {task.data.model_key}
      </p>
      <p className="break-words text-sm text-muted-foreground">
        Available until {task.data.expires_at} (UTC)
      </p>
      <Link
        className={cn(
          buttonVariants({ variant: "outline", size: "sm" }),
          "min-h-11 w-full sm:min-h-8 sm:w-auto"
        )}
        href={"/documents/" + task.data.document_id}
      >
        Open reviewed document
      </Link>
    </div>
  )
}
function Activity() {
  const [page, setPage] = useState(1)
  const [selected, select] = useState("")
  const tasks = useTasks(page)
  if (tasks.isPending)
    return (
      <p
        role="status"
        className="rounded-xl border border-border/70 bg-muted/40 p-4 text-sm text-muted-foreground"
      >
        Loading activity…
      </p>
    )
  if (tasks.isError)
    return (
      <p
        role="alert"
        className="rounded-xl border border-destructive/30 bg-destructive/5 p-4 text-sm text-destructive"
      >
        Synthetic document activity is unavailable.
      </p>
    )
  return (
    <section className="space-y-4">
      <h2 className="text-lg font-semibold">Approved extractions</h2>
      {!tasks.data.items.length && (
        <p className="rounded-xl border border-dashed border-border bg-muted/30 p-4 text-sm text-muted-foreground">
          No current approvals. Review a synthetic image in{" "}
          <Link
            className="font-medium text-primary underline underline-offset-4"
            href="/documents"
          >
            Documents
          </Link>
          .
        </p>
      )}
      {tasks.data.items.map((task) => (
        <article
          className="space-y-4 rounded-2xl border border-border/70 bg-card/90 p-5 shadow-sm"
          key={task.id}
        >
          <h3 className="break-words font-semibold">{task.title}</h3>
          <Button
            variant="outline"
            className="min-h-11 w-full sm:min-h-8 sm:w-auto"
            aria-expanded={selected === task.id}
            onClick={() => select(selected === task.id ? "" : task.id)}
          >
            {selected === task.id ? "Hide details" : "View details"}
          </Button>
          {selected === task.id && <Detail id={task.id} />}
        </article>
      ))}
      <div className="flex flex-wrap gap-2">
        {page > 1 && (
          <Button
            className="min-h-11 sm:min-h-8"
            onClick={() => setPage(page - 1)}
          >
            Previous
          </Button>
        )}
        {tasks.data.more && (
          <Button
            className="min-h-11 sm:min-h-8"
            onClick={() => setPage(page + 1)}
          >
            Next
          </Button>
        )}
      </div>
    </section>
  )
}
export function IntelligenceActivity() {
  const [client] = useState(() => new QueryClient())
  return (
    <QueryClientProvider client={client}>
      <Activity />
    </QueryClientProvider>
  )
}
