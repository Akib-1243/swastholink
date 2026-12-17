import { apiClient } from "@/lib/api/client"
export const listTasks = (page: number) =>
  apiClient.sharedServices.documents.listApprovedTasks(page)
export const taskDetail = (id: string) =>
  apiClient.sharedServices.documents.approvedTask(id)
