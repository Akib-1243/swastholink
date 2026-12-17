import { useQuery, useQueryClient, useMutation } from "@tanstack/react-query"
import { governance } from "../api/governance"
import type { GovernanceReview } from "@swastholink/contracts"
export function useGovernance(task: string) {
  const client = useQueryClient()
  const data = useQuery({
    queryKey: ["governance", task],
    retry: false,
    gcTime: 0,
    queryFn: async () => {
      const [reviews, settings] = await Promise.all([
        governance.reviews(task),
        governance.settings(),
      ])
      const setting = settings.find((s) => s.task_type === task)
      return { reviews, setting }
    },
  })
  const setting = data.data?.setting
  const latest = data.data?.reviews[0]
  const save = useMutation({
    mutationFn: async (
      action: GovernanceReview["decision"] | "toggle" | "create"
    ) => {
      if (action === "create") {
        await governance.create(task)
        return
      }
      if (action === "toggle") {
        if (!setting) throw new Error("Missing setting")
        await governance.change(
          setting.id,
          setting.version,
          !setting.enabled,
          setting.enabled ? null : (latest?.id ?? null)
        )
        return
      }
      await governance.record(
        task,
        latest?.revision ?? 0,
        action,
        setting?.configured_model ?? setting?.model_key
      )
    },
    onSettled: () => client.invalidateQueries({ queryKey: ["governance"] }),
  })
  return { data, save, setting, latest }
}

export function useWorkflows() {
  const client = useQueryClient()
  const history = useQuery({
    queryKey: ["governance", "runs"],
    queryFn: governance.workflows,
    retry: false,
    gcTime: 0,
  })
  const run = useMutation({
    mutationFn: (args: Parameters<typeof governance.run>) =>
      governance.run(...args),
    onSuccess: () =>
      client.invalidateQueries({ queryKey: ["governance", "runs"] }),
  })
  const detail = useMutation({ mutationFn: governance.workflow })
  return { history, run, detail }
}
