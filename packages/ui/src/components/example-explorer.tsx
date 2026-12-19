"use client"
import { useState } from "react"
import { Button } from "./button"

type Entry = { id: string; label: string; feedback: string | null }
type Result = {
  model?: string
  id: string
  output: string
  status: string
  sources: string[]
}

export function ExampleExplorer<
  T extends string,
  F extends string,
  R extends string,
>({
  actions,
  fixtures,
  ratings,
  initial,
  entries,
  result,
  busy,
  error,
  onRun,
  onOpen,
  onRate,
  onContinue,
}: {
  actions: Readonly<Partial<Record<T, string>>>
  fixtures: readonly F[]
  ratings: readonly R[]
  initial: T
  entries: Entry[]
  result?: Result
  busy: boolean
  error: boolean
  onRun: (action: T, fixture: F) => void
  onOpen: (id: string) => void
  onRate: (id: string, choice: R) => void
  onContinue?: (action: T) => void
}) {
  const [action, setAction] = useState(initial)
  const [fixture, setFixture] = useState(fixtures[0])
  const entry = entries.find((item) => item.id === result?.id)
  return (
    <section className="space-y-6">
      <fieldset
        disabled={busy}
        className="flex flex-wrap items-end gap-4 rounded-2xl border border-border/70 bg-card/90 p-5 shadow-sm sm:p-6"
      >
        <legend className="px-1 font-semibold">Try a fictional example</legend>
        <label className="grid min-w-48 gap-2 text-sm font-medium">
          Action
          <select
            className="min-h-11 rounded-lg border border-input bg-background px-3 text-sm font-normal shadow-sm outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 sm:min-h-9"
            value={action}
            onChange={(e) => setAction(e.target.value as T)}
          >
            {(Object.keys(actions) as T[]).map((key) => (
              <option key={key} value={key}>
                {actions[key]}
              </option>
            ))}
          </select>
        </label>
        <label className="grid min-w-48 gap-2 text-sm font-medium">
          Example
          <select
            className="min-h-11 rounded-lg border border-input bg-background px-3 text-sm font-normal shadow-sm outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 sm:min-h-9"
            value={fixture}
            onChange={(e) => setFixture(e.target.value as F)}
          >
            {fixtures.map((f) => (
              <option key={f}>{f}</option>
            ))}
          </select>
        </label>
        <Button
          disabled={!fixture}
          className="min-h-11 sm:min-h-9"
          onClick={() => fixture && onRun(action, fixture)}
        >
          Run example
        </Button>
      </fieldset>
      {busy && (
        <p
          role="status"
          className="rounded-xl border border-border/70 bg-muted/40 p-4 text-sm text-muted-foreground"
        >
          Checking access and loading results...
        </p>
      )}
      {error && (
        <p
          role="alert"
          className="rounded-xl border border-destructive/30 bg-destructive/5 p-4 text-sm text-destructive"
        >
          This example is unavailable. Check your access or try a current
          example.
        </p>
      )}
      {result && entry && !error && (
        <article
          className="space-y-4 rounded-2xl border border-border/70 bg-card/90 p-5 shadow-sm sm:p-6"
          aria-live="polite"
        >
          <h2 className="break-words text-lg font-semibold">{entry.label}</h2>
          <p className="inline-flex rounded-lg bg-primary/10 px-3 py-2 text-sm font-medium text-primary">
            {result.status.replaceAll("_", " ")} · Human review required
          </p>
          {result.model && (
            <p className="text-sm text-muted-foreground">
              {result.model === "synthetic-v1"
                ? "Local fictional example"
                : "Source check via OpenRouter / " + result.model}
            </p>
          )}
          <p className="break-words whitespace-pre-wrap rounded-xl bg-muted/40 p-4 leading-relaxed">
            {result.output}
          </p>
          {result.sources.length > 0 && (
            <p className="break-words rounded-xl border border-border/70 p-4 text-sm text-muted-foreground">
              Sources · {result.sources.join(", ")}
            </p>
          )}
          {onContinue && (
            <Button
              disabled={busy}
              variant="outline"
              className="min-h-11 w-full sm:min-h-9 sm:w-auto"
              onClick={() => onContinue(action)}
            >
              Continue with this action on the original example
            </Button>
          )}
          {entry.feedback ? (
            <p>Feedback saved · {entry.feedback}</p>
          ) : (
            <fieldset
              disabled={busy}
              className="flex flex-wrap gap-2 rounded-xl border border-border/70 p-4"
            >
              <legend>Rate this result</legend>
              {ratings.map((r) => (
                <Button
                  variant="outline"
                  key={r}
                  className="min-h-11 sm:min-h-9"
                  onClick={() => onRate(entry.id, r)}
                >
                  {r}
                </Button>
              ))}
            </fieldset>
          )}
        </article>
      )}
      <section className="space-y-3" aria-labelledby="example-activity-heading">
        <div>
          <h2
            id="example-activity-heading"
            className="text-lg font-semibold"
          >
            Recent activity ({entries.length})
          </h2>
          <p className="mt-1 text-sm text-muted-foreground">
            Up to 25 results from the last 10 minutes.
          </p>
        </div>
        {!entries.length && (
          <p className="rounded-xl border border-dashed border-border bg-muted/30 p-4 text-sm text-muted-foreground">
            No current examples.
          </p>
        )}
        {entries.length > 0 && (
          <ul className="divide-y divide-border rounded-xl border border-border/70 bg-card/80">
            {entries.map((item) => (
              <li key={item.id}>
                <button
                  className="w-full min-h-11 px-4 py-3 text-left text-sm outline-none transition-colors hover:bg-muted/40 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset disabled:cursor-not-allowed disabled:opacity-60"
                  disabled={busy}
                  onClick={() => onOpen(item.id)}
                >
                  {item.label}
                  {item.feedback && " · " + item.feedback}
                </button>
              </li>
            ))}
          </ul>
        )}
      </section>
    </section>
  )
}
