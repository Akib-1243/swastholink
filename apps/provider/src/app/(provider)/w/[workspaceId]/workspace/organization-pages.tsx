"use client"
import { OrganizationPage } from "@/features/workspace/organization"

export function OrganizationOverviewPage() {
  return <OrganizationPage view="overview" />
}

export function OrganizationLocationsPage() {
  return <OrganizationPage view="locations" />
}

export function OrganizationProfilePage() {
  return <OrganizationPage view="profile" />
}

export function OrganizationMembersPage() {
  return <OrganizationPage view="members" />
}
