"use client"

import { Input } from "@swastholink/ui/components/input"
import { useState } from "react"
import { FormField, OptionSelect } from "@/components/shared"
import { enrollOrganization } from "../api/enroll"
import { organizationTypeOptions } from "../constants"
import { useEnrollment } from "../hooks/use-enrollment"
import type { OrganizationType } from "../types/enrollment"
import { toSlug } from "../utils/to-slug"
import { EnrollmentFormCard } from "./enrollment-form-card"

export function OrganizationEnrollmentForm() {
  const [name, setName] = useState("")
  const [slug, setSlug] = useState("")
  const [organizationType, setOrganizationType] =
    useState<OrganizationType>("clinic")
  const [facilityName, setFacilityName] = useState("")
  const [facilityCity, setFacilityCity] = useState("")
  const { pending, error, enroll } = useEnrollment(
    "Could not register organization."
  )

  function handleSubmit() {
    void enroll(() =>
      enrollOrganization({
        name,
        slug,
        organizationType,
        facility: facilityName.trim()
          ? { name: facilityName.trim(), city: facilityCity.trim() || null }
          : undefined,
      })
    )
  }

  function changeName(value: string) {
    setName(value)
    if (!slug) setSlug(toSlug(value))
  }

  return (
    <EnrollmentFormCard
      step="Organization"
      title="Register a healthcare organization"
      description="Creates an organization, default workspace, and verification request."
      submitLabel="Create organization"
      pendingLabel="Registering..."
      error={error}
      pending={pending}
      onSubmit={handleSubmit}
    >
      <FormField id="org-name" label="Organization name">
        <Input
          id="org-name"
          required
          disabled={pending}
          value={name}
          onChange={(e) => changeName(e.target.value)}
        />
      </FormField>
      <FormField id="org-slug" label="URL slug">
        <Input
          id="org-slug"
          required
          placeholder="dhaka-care-clinic"
          disabled={pending}
          value={slug}
          onChange={(e) => setSlug(e.target.value)}
        />
      </FormField>
      <FormField id="org-type" label="Organization type">
        <OptionSelect
          id="org-type"
          options={organizationTypeOptions}
          value={organizationType}
          disabled={pending}
          onChange={setOrganizationType}
        />
      </FormField>
      <FormField id="fac-name" label="Primary facility name (optional)">
        <Input
          id="fac-name"
          disabled={pending}
          value={facilityName}
          onChange={(e) => setFacilityName(e.target.value)}
        />
      </FormField>
      <FormField id="fac-city" label="City (optional)">
        <Input
          id="fac-city"
          disabled={pending}
          value={facilityCity}
          onChange={(e) => setFacilityCity(e.target.value)}
        />
      </FormField>
    </EnrollmentFormCard>
  )
}
