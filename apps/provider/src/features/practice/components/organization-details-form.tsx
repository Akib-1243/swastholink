"use client"

import { ApiError } from "@swastholink/api-client"
import type { HealthcareOrganization } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { Switch } from "@swastholink/ui/components/switch"
import { Textarea } from "@swastholink/ui/components/textarea"
import { useParams } from "next/navigation"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import {
  useSaveOrganizationDetails,
  useWorkspaceOrganization,
} from "../hooks/use-practice-details"
import { organizationDetailsSchema } from "../schemas/practice-details"

/** The organization's public summary and ambulance flag. Hidden when the workspace has no organization. */
export function OrganizationDetailsForm() {
  const { workspaceId } = useParams<{ workspaceId: string }>()
  const organization = useWorkspaceOrganization(workspaceId)
  if (!organization.data) return null
  return (
    <OrganizationDetailsEditor
      key={organization.data.version}
      workspaceId={workspaceId}
      organization={organization.data}
    />
  )
}

function OrganizationDetailsEditor({
  workspaceId,
  organization,
}: {
  readonly workspaceId: string
  readonly organization: HealthcareOrganization
}) {
  const save = useSaveOrganizationDetails(workspaceId)
  const [summary, setSummary] = useState(organization.summary ?? "")
  const [ambulance, setAmbulance] = useState(organization.ambulanceAvailable)
  const [error, setError] = useState("")

  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const parsed = organizationDetailsSchema.safeParse({
      summary,
      ambulanceAvailable: ambulance,
    })
    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? "Check the fields.")
      return
    }
    setError("")
    save.mutate({ organization, details: parsed.data })
  }

  return (
    <form onSubmit={submit}>
      <SectionCard title={`Public listing: ${organization.name}`}>
        <FormField
          id="org-summary"
          label="Short summary"
          hint="One or two sentences shown on the listing card. At most 500 characters."
        >
          <Textarea
            id="org-summary"
            rows={3}
            maxLength={500}
            value={summary}
            onChange={(event) => setSummary(event.target.value)}
          />
        </FormField>
        <label className="flex items-center justify-between gap-4 rounded-xl bg-muted/40 p-4 text-sm">
          <span>
            <span className="font-medium">Ambulance available</span>
            <span className="block text-muted-foreground">
              Shown to patients looking for emergency care.
            </span>
          </span>
          <Switch checked={ambulance} onCheckedChange={setAmbulance} />
        </label>
        <Button
          type="submit"
          loading={save.isPending}
          disabled={save.isPending}
          className="self-start"
        >
          {save.isPending ? "Saving…" : "Save listing"}
        </Button>
        {error ? (
          <p role="alert" className="text-sm text-destructive">
            {error}
          </p>
        ) : null}
        {save.isSuccess ? (
          <p role="status" className="text-sm text-primary">
            Listing saved.
          </p>
        ) : null}
        {save.isError ? (
          <p role="alert" className="text-sm text-destructive">
            {save.error instanceof ApiError && save.error.status === 409
              ? "Someone changed this listing meanwhile. Reload the page and try again."
              : save.error instanceof ApiError && save.error.status === 403
                ? "Only organization managers can change the listing."
                : "The listing could not be saved."}
          </p>
        ) : null}
      </SectionCard>
    </form>
  )
}
