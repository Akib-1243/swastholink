"use client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { useState } from "react"
import { ExampleExplorer } from "@swastholink/ui/components/example-explorer"
import {
  feedbackChoices,
  fixtures,
  type ExampleAction,
} from "@swastholink/contracts"
import { useExamples } from "../hooks/use-examples"

type Props = { workspace?: string; initialId?: string; initial?: ExampleAction }
const actions = {
  conversation: "Start a conversation",
  messages: "Look up the sample field",
  "explain-report": "Explain a report",
  "summarize-records": "Summarize records",
  knowledge: "Search the glossary",
}
function Examples({ workspace, initialId, initial = "conversation" }: Props) {
  const { history, entry, detail, run, rate, open, id } = useExamples(
    workspace,
    initialId
  )
  if (history.isPending)
    return (
      <p
        role="status"
        className="rounded-xl border border-border/70 bg-muted/40 p-4 text-sm text-muted-foreground"
      >
        Checking access...
      </p>
    )
  if (history.isError)
    return (
      <p
        role="alert"
        className="rounded-xl border border-destructive/30 bg-destructive/5 p-4 text-sm text-destructive"
      >
        The fictional assistant is unavailable for this account.
      </p>
    )
  const result = detail.data
  const reset = () => {
    rate.reset()
    run.reset()
  }
  return (
    <ExampleExplorer
      actions={actions}
      initial={initial}
      fixtures={fixtures}
      ratings={feedbackChoices}
      entries={history.data.map((item) => ({
        id: item.id,
        label: [
          item.workflow_key.replaceAll("_", " "),
          item.fixture,
          item.created_at,
        ].join(" · "),
        feedback: item.feedback,
      }))}
      result={result && { ...result, sources: result.source_refs }}
      busy={run.isPending || rate.isPending || detail.isFetching}
      error={run.isError || rate.isError || detail.isError || !!(id && !entry)}
      onRun={(action, fixture) => {
        reset()
        open(undefined)
        run.mutate({ action, fixture })
      }}
      onContinue={
        entry?.conversation_id
          ? (action) => {
              reset()
              run.mutate({
                action: action === "conversation" ? "messages" : action,
                fixture: entry.fixture,
                thread:
                  action === "knowledge"
                    ? undefined
                    : (entry.conversation_id ?? undefined),
              })
            }
          : undefined
      }
      onOpen={(value) => {
        reset()
        open(value)
      }}
      onRate={(value, choice) => rate.mutate({ id: value, choice })}
    />
  )
}
export function FictionalAssistant(props: Props) {
  const [client] = useState(() => new QueryClient())
  return (
    <QueryClientProvider client={client}>
      <Examples key={props.workspace ?? "patient"} {...props} />
    </QueryClientProvider>
  )
}
