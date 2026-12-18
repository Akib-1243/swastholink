"use client"

import Link from "next/link"
import { AllToolsDialog as SharedAllToolsDialog } from "@swastholink/ui/components/all-tools-dialog"
import { navigation, type NavigationItem } from "@/config/navigation"

const allToolGroups: readonly {
  label: string
  items: readonly NavigationItem[]
}[] = [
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

export function AllToolsDialog() {
  return (
    <SharedAllToolsDialog
      title="All admin tools"
      description="Every section in the administration console."
      groups={allToolGroups}
      LinkComponent={Link}
    />
  )
}
