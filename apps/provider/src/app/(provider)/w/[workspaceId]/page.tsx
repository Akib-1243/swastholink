import type { Metadata } from "next"
import { redirect } from "next/navigation"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Workspace" }

export default async function WorkspaceOverviewPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  redirect(routes.workspaceScoped.dashboard(workspaceId))
}
