import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import type {
  Fixture,
  ExampleAction,
  FeedbackChoice,
} from "@swastholink/contracts"
import { examples } from "../api/examples"
import { useState } from "react"
export function useExamples(workspace?: string, initialId?: string) {
  const [id, open] = useState(initialId)
  const client = useQueryClient()
  const key = ["examples", workspace]
  const history = useQuery({
    queryKey: key,
    queryFn: () => examples().list("usage", workspace),
    retry: false,
    gcTime: 0,
    refetchInterval: 15000,
  })
  const entry = history.data?.find((row) => row.id === id)
  const detail = useQuery({
    queryKey: ["example", workspace, id],
    enabled: !!entry,
    queryFn: () =>
      examples().result(
        entry?.workflow_key === "knowledge" ? "knowledge" : "conversation",
        id ?? "",
        workspace
      ),
    retry: false,
    gcTime: 0,
  })
  const run = useMutation({
    mutationFn: ({
      action,
      fixture,
      thread,
    }: {
      action: ExampleAction
      fixture: Fixture
      thread?: string
    }) => examples().run(action, fixture, workspace, thread),
    onSuccess: async (result) => {
      await client.invalidateQueries({ queryKey: key })
      open(result.id)
    },
  })
  const rate = useMutation({
    mutationFn: ({ id, choice }: { id: string; choice: FeedbackChoice }) =>
      examples().rate(id, choice, workspace),
    onSettled: () => client.invalidateQueries({ queryKey: key }),
  })
  return { history, entry, detail, run, rate, open, id }
}
