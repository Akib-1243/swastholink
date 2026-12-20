"use client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { useState } from "react"
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { ExampleExplorer } from "@swastholink/ui/components/example-explorer"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { icons } from "@swastholink/ui/icons"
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
      <div role="status" aria-label="Checking access" className="space-y-2">
        <Skeleton aria-hidden="true" className="h-24 w-full" />
        <span className="sr-only">Checking access...</span>
      </div>
    )
  if (history.isError)
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>
          The fictional assistant is unavailable for this account.
        </AlertTitle>
        <AlertDescription>
          Access may be restricted or the service may be unavailable.
        </AlertDescription>
      </Alert>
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
