"use client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { useState } from "react"
import Link from "next/link"
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import {
  Button,
  buttonVariants,
} from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import { useTask, useTasks } from "../hooks/use-tasks"

function Detail({ id }: { id: string }) {
  const task = useTask(id)
  const ArrowUpRight = icons["arrow-up-right"]
  if (task.isPending)
    return (
      <div role="status" aria-label="Checking access" className="space-y-2">
        <Skeleton aria-hidden="true" className="h-20 w-full" />
        <span className="sr-only">Checking access…</span>
      </div>
    )
  if (task.isError)
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This task is no longer available.</AlertTitle>
      </Alert>
    )
  return (
    <div className="space-y-3 rounded-2xl border border-border bg-muted/20 p-4">
      <p className="text-sm font-medium">
        Approved · {task.data.model_key}
      </p>
      <p className="text-sm break-words text-muted-foreground">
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
        <ArrowUpRight aria-hidden="true" />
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
      <div role="status" aria-label="Loading" className="space-y-3">
        <Skeleton aria-hidden="true" className="h-28 w-full" />
        <Skeleton aria-hidden="true" className="h-28 w-full" />
        <span className="sr-only">Loading activity…</span>
      </div>
    )
  if (tasks.isError)
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Synthetic document activity is unavailable.</AlertTitle>
        <AlertDescription>
          Access may be restricted or the service may be unavailable.
        </AlertDescription>
      </Alert>
    )
  return (
    <section className="space-y-4">
      <h2 className="text-lg font-semibold tracking-tight">
        Approved extractions
      </h2>
      {!tasks.data.items.length && (
        <Card>
          <CardContent>
            <EmptyState
              icon="sparkles"
              title="Nothing approved yet"
              description="No current approvals. Review a synthetic image in Documents."
            />
          </CardContent>
        </Card>
      )}
      {tasks.data.items.map((task) => (
        <Card key={task.id}>
          <CardHeader>
            <CardTitle>
              <h3 className="text-base font-semibold break-words">
                {task.title}
              </h3>
            </CardTitle>
            <CardDescription>Synthetic text extraction</CardDescription>
          </CardHeader>
          <CardContent className="space-y-4">
            <Button
              variant="outline"
              className="min-h-11 w-full sm:min-h-8 sm:w-auto"
              aria-expanded={selected === task.id}
              onClick={() => select(selected === task.id ? "" : task.id)}
            >
              {selected === task.id ? "Hide details" : "View details"}
            </Button>
            {selected === task.id && <Detail id={task.id} />}
          </CardContent>
        </Card>
      ))}
      <div className="flex flex-wrap gap-2">
        {page > 1 && (
          <Button
            variant="outline"
            className="min-h-11 sm:min-h-8"
            onClick={() => setPage(page - 1)}
          >
            Previous
          </Button>
        )}
        {tasks.data.more && (
          <Button
            variant="outline"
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
