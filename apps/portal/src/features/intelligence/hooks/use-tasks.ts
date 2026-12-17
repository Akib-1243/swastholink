import { useQuery } from "@tanstack/react-query"
import { listTasks, taskDetail } from "../api/tasks"
export function useTasks(page: number) {
  return useQuery({
    queryKey: ["approved-tasks", page],
    queryFn: () => listTasks(page),
    gcTime: 0,
    retry: false,
  })
}
export function useTask(id: string) {
  return useQuery({
    queryKey: ["approved-task", id],
    queryFn: () => taskDetail(id),
    gcTime: 0,
    retry: false,
  })
}
