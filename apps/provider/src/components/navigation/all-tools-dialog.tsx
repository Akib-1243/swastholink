"use client"

import Link from "next/link"
import { AllToolsDialog as SharedAllToolsDialog } from "@swastholink/ui/components/all-tools-dialog"
import { buildWorkspaceNavigation } from "@/config/navigation"

export function AllToolsDialog({
  workspaceId,
  capabilities,
}: {
  workspaceId: string
  capabilities: readonly string[]
}) {
  const navigation = buildWorkspaceNavigation(workspaceId, capabilities)

  const groups = [
    { label: "Care", items: navigation.main },
    { label: "Operations", items: navigation.operations },
    { label: "Organization", items: navigation.organization },
  ]

  return (
    <SharedAllToolsDialog
      title="All workspace tools"
      description="Every section in this provider workspace."
      groups={groups}
      LinkComponent={Link}
      dialogClassName="sm:max-w-3xl"
    />
  )
}
