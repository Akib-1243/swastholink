"use client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { useState } from "react"
import Link from "next/link"
import { Button } from "@swastholink/ui/components/button"
import { useTask, useTasks } from "../hooks/use-tasks"
function Detail({ id }: { id: string }) {
  const task = useTask(id)
  if (task.isPending) return <p role="status">Checking access…</p>
  if (task.isError) return <p role="alert">This task is no longer available.</p>
  return (
    <div className="space-y-2 break-words">
      <p>Approved · {task.data.model_key}</p>
      <p>Available until {task.data.expires_at} (UTC)</p>
      <Link className="underline" href={"/documents/" + task.data.document_id}>
        Open reviewed document
      </Link>
    </div>
  )
}
function Activity() {
  const [page, setPage] = useState(1)
  const [selected, select] = useState("")
  const tasks = useTasks(page)
  if (tasks.isPending) return <p role="status">Loading activity…</p>
  if (tasks.isError)
    return <p role="alert">Synthetic document activity is unavailable.</p>
  return (
    <section className="space-y-4">
      <h2 className="text-lg font-semibold">Approved extractions</h2>
      {!tasks.data.items.length && (
        <p>
          No current approvals. Review a synthetic image in{" "}
          <Link className="underline" href="/documents">
            Documents
          </Link>
          .
        </p>
      )}
      {tasks.data.items.map((task) => (
        <article className="space-y-3 rounded-lg border p-4" key={task.id}>
          <h3 className="font-medium break-words">{task.title}</h3>
          <Button
            variant="outline"
            aria-expanded={selected === task.id}
            onClick={() => select(selected === task.id ? "" : task.id)}
          >
            {selected === task.id ? "Hide details" : "View details"}
          </Button>
          {selected === task.id && <Detail id={task.id} />}
        </article>
      ))}
      <div className="flex gap-2">
        {page > 1 && (
          <Button onClick={() => setPage(page - 1)}>Previous</Button>
        )}
        {tasks.data.more && (
          <Button onClick={() => setPage(page + 1)}>Next</Button>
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
