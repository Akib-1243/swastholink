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
        className="flex flex-wrap items-end gap-4 rounded-xl border p-4"
      >
        <legend className="font-semibold">Try a fictional example</legend>
        <label className="grid gap-1">
          Action
          <select
            className="rounded border p-2"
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
        <label className="grid gap-1">
          Example
          <select
            className="rounded border p-2"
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
          onClick={() => fixture && onRun(action, fixture)}
        >
          Run example
        </Button>
      </fieldset>
      {busy && <p role="status">Checking access and loading results...</p>}
      {error && (
        <p role="alert">
          This example is unavailable. Check your access or try a current
          example.
        </p>
      )}
      {result && entry && !error && (
        <article className="space-y-3 rounded-xl border p-4" aria-live="polite">
          <h2 className="font-semibold">{entry.label}</h2>
          <p>{result.status.replaceAll("_", " ")} · Human review required</p>
          {result.model && (
            <p className="text-sm">
              {result.model === "synthetic-v1"
                ? "Local fictional example"
                : "Source check via OpenRouter / " + result.model}
            </p>
          )}
          <p className="break-words whitespace-pre-wrap">{result.output}</p>
          {result.sources.length > 0 && (
            <p className="text-sm break-words">
              Sources · {result.sources.join(", ")}
            </p>
          )}
          {onContinue && (
            <Button
              disabled={busy}
              variant="outline"
              onClick={() => onContinue(action)}
            >
              Continue with this action on the original example
            </Button>
          )}
          {entry.feedback ? (
            <p>Feedback saved · {entry.feedback}</p>
          ) : (
            <fieldset disabled={busy} className="flex flex-wrap gap-2">
              <legend>Rate this result</legend>
              {ratings.map((r) => (
                <Button
                  variant="outline"
                  key={r}
                  onClick={() => onRate(entry.id, r)}
                >
                  {r}
                </Button>
              ))}
            </fieldset>
          )}
        </article>
      )}
      <h2 className="font-semibold">Recent activity ({entries.length})</h2>
      <p className="text-sm">Up to 25 results from the last 10 minutes.</p>
      {!entries.length && <p>No current examples.</p>}
      <ul className="divide-y">
        {entries.map((item) => (
          <li key={item.id}>
            <button
              className="w-full py-3 text-left underline"
              disabled={busy}
              onClick={() => onOpen(item.id)}
            >
              {item.label}
              {item.feedback && " · " + item.feedback}
            </button>
          </li>
        ))}
      </ul>
    </section>
  )
}
