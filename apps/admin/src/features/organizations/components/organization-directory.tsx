"use client"

import { DirectoryPanel } from "@/components/shared"
import { useDirectory } from "@/hooks/use-directory"
import { getOrganizations } from "../api/get-organizations"
import { OrganizationRow } from "./organization-row"

export function OrganizationDirectory() {
  return (
    <DirectoryPanel
      directory={useDirectory(getOrganizations)}
      renderRow={(organization) => (
        <OrganizationRow key={organization.id} organization={organization} />
      )}
    />
  )
}
