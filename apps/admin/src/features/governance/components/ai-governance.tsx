"use client"
import { useState } from "react"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { syntheticTasks, fixtures, type Fixture } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { Checkbox } from "@swastholink/ui/components/checkbox"
import {
  FormSkeleton,
  LoadingRegion,
} from "@swastholink/ui/components/skeleton-patterns"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { useGovernance, useWorkflows } from "../hooks/use-governance"
function Policy({ task }: { task: string }) {
  const { data, save, setting, latest } = useGovernance(task)
  if (data.isPending)
    return (
      <LoadingRegion label="Loading policy">
        <FormSkeleton fields={3} />
      </LoadingRegion>
    )
  if (data.isError)
    return (
      <p role="alert">AI governance is unavailable or you lack permission.</p>
    )
  return (
    <fieldset
      disabled={save.isPending || data.isFetching}
      className="space-y-4 rounded-2xl bg-muted/40 p-4 shadow-sm shadow-foreground/5"
    >
      <legend className="font-medium">Local synthetic policy</legend>
      <p>
        {task === "extraction"
          ? "Tesseract.js 6.0.1 English and Bangla"
          : (setting?.configured_model ??
            setting?.model_key ??
            latest?.model_key ??
            "Create a setting to see its model")}{" "}
        · local-v1
      </p>
      <p>
        Latest decision: {latest?.decision ?? "No review"}. A new review
        disables the setting.
      </p>
      <div className="flex flex-wrap gap-2">
        <Button disabled={!setting} onClick={() => save.mutate("approved")}>
          Approve
        </Button>
        <Button variant="outline" onClick={() => save.mutate("rejected")}>
          Reject
        </Button>
        <Button variant="outline" onClick={() => save.mutate("suspended")}>
          Suspend
        </Button>
      </div>
      {!setting ? (
        <Button variant="outline" onClick={() => save.mutate("create")}>
          Create disabled setting
        </Button>
      ) : (
        <Button
          disabled={!setting.enabled && latest?.decision !== "approved"}
          onClick={() => save.mutate("toggle")}
        >
          {setting.enabled ? "Disable" : "Enable"} local setting
        </Button>
      )}
      {save.isError && (
        <p role="alert">
          Change failed. Check the latest decision before retrying.
        </p>
      )}
      {save.isSuccess && <p role="status">Policy saved.</p>}
      {setting?.enabled &&
        latest?.decision === "approved" &&
        task !== "extraction" && <Runner key={setting.version} task={task} />}
      <h2 className="font-medium">Recent reviews</h2>
      <ol>
        {data.data.reviews.map((r) => (
          <li key={r.id}>
            Revision {r.revision} · {r.decision} · {r.reviewed_at} · reviewer{" "}
            {r.reviewer_id}
          </li>
        ))}
      </ol>
    </fieldset>
  )
}
export function AiGovernance() {
  const [client] = useState(() => new QueryClient())
  const [task, setTask] = useState("assistant")
  return (
    <QueryClientProvider client={client}>
      <label className="block">
        Task{" "}
        <NativeSelect
          value={task}
          onChange={(e) => setTask(e.target.value)}
          aria-label="Task"
        >
          {syntheticTasks.map((t) => (
            <NativeSelectOption key={t} value={t}>
              {t.replaceAll("_", " ")}
            </NativeSelectOption>
          ))}
        </NativeSelect>
      </label>
      <Policy key={task} task={task} />
    </QueryClientProvider>
  )
}

function Runner({ task }: { task: string }) {
  const [fixture, setFixture] = useState<Fixture>("complete")
  const [previous, setPrevious] = useState("")
  const [explain, setExplain] = useState(false)
  const { history, run, detail } = useWorkflows()
  const result = detail.data ?? run.data
  const parents =
    history.data?.filter((r) =>
      ["agents", "workflows"].includes(r.workflow_key)
    ) ?? []
  return (
    <fieldset
      disabled={run.isPending || detail.isPending}
      className="space-y-3 rounded-2xl bg-muted/40 p-4 shadow-sm shadow-foreground/5"
    >
      <legend>Local synthetic check</legend>
      {task === "executions" ? (
        <label>
          Previous run{" "}
          <NativeSelect
            value={previous}
            onChange={(e) => setPrevious(e.target.value)}
            aria-label="Previous run"
          >
            <NativeSelectOption value="">Choose a run</NativeSelectOption>
            {parents.map((r) => (
              <NativeSelectOption key={r.id} value={r.id}>
                {r.workflow_key} · {r.created_at}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </label>
      ) : (
        task !== "evaluation" && (
          <label>
            Fixture{" "}
            <NativeSelect
              value={fixture}
              onChange={(e) => setFixture(e.target.value as Fixture)}
              aria-label="Fixture"
            >
              {fixtures.map((f) => (
                <NativeSelectOption key={f}>{f}</NativeSelectOption>
              ))}
            </NativeSelect>
          </label>
        )
      )}
      {task === "assistant" && (
        <label className="flex items-center gap-2">
          <Checkbox
            checked={explain}
            onCheckedChange={(checked) => setExplain(checked === true)}
          />
          Explain report
        </label>
      )}
      <Button
        disabled={task === "executions" && !previous}
        onClick={() => {
          detail.reset()
          run.mutate([
            explain ? "explain_report" : task,
            parents.find((r) => r.id === previous)?.fixture ?? fixture,
            previous || undefined,
          ])
        }}
      >
        Run synthetic check
      </Button>
      {(run.isError || detail.isError || history.isError) && (
        <p role="alert">
          Check unavailable. Verify the local service and current approval.
        </p>
      )}
      {result && (
        <div role="status" className="break-words whitespace-pre-wrap">
          <strong>{result.status} · Human review required</strong>
          <p>{result.model}</p>
          <p>{result.output}</p>
          <p>{result.source_refs.join(", ")}</p>
          {result.vector && <p>{result.vector.join(", ")}</p>}
        </div>
      )}
      <h3>My recent runs · 10 minute window</h3>
      {history.data
        ?.filter(
          (r) =>
            r.workflow_key === task ||
            (task === "assistant" && r.workflow_key === "explain_report")
        )
        .map((r) => (
          <Button
            key={r.id}
            variant="outline"
            onClick={() => {
              run.reset()
              detail.mutate(r.id)
            }}
          >
            {r.fixture} · {r.created_at}
          </Button>
        ))}
    </fieldset>
  )
}
