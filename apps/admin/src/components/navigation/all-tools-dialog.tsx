"use client"

import Link from "next/link"
import { AllToolsDialog as SharedAllToolsDialog } from "@swastholink/ui/components/all-tools-dialog"
import type { NavigationItem } from "@/config/navigation"
import {
  adminNavigationFor,
  type AdminNavigation,
} from "@/config/navigation-access"

function allToolGroupsFor(navigation: AdminNavigation): readonly {
  label: string
  items: readonly NavigationItem[]
}[] {
  return [
    { label: "Overview", items: navigation.main },
    { label: "Organizations", items: navigation.organizations },
    { label: "Professionals", items: navigation.professionals },
    { label: "Providers", items: navigation.providers },
    { label: "Governance", items: navigation.governance },
    { label: "Operations", items: navigation.operations },
    { label: "Finance", items: navigation.finance },
    { label: "Content", items: navigation.content },
    { label: "Integrations", items: navigation.integrations },
    { label: "Platform", items: navigation.platform },
    { label: "Support", items: navigation.support },
    { label: "Security", items: navigation.security },
  ]
}

export function AllToolsDialog({
  capabilities,
}: {
  capabilities: readonly string[]
}) {
  return (
    <SharedAllToolsDialog
      title="All admin tools"
      description="Every section in the administration console."
      groups={allToolGroupsFor(adminNavigationFor(capabilities))}
      LinkComponent={Link}
    />
  )
}
