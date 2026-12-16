"use client"

import { DirectoryPanel } from "@/components/shared"
import { useOrganizations } from "../hooks/use-organizations"
import { OrganizationRow } from "./organization-row"

export function OrganizationDirectory() {
  return (
    <DirectoryPanel
      directory={useOrganizations()}
      renderRow={(organization) => (
        <OrganizationRow key={organization.id} organization={organization} />
      )}
    />
  )
}
