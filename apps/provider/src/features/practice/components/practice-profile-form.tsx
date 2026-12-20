"use client"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { Textarea } from "@swastholink/ui/components/textarea"
import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { WorkspaceProviderProfile } from "@swastholink/contracts"
import { useParams } from "next/navigation"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import {
  useSaveWorkspaceProviderProfile,
  useWorkspaceProviderProfile,
} from "../hooks/use-workspace-provider-profile"
import { saveWorkspaceProviderProfileSchema } from "../schemas/save-workspace-provider-profile"

export function PracticeProfileForm() {
  const { workspaceId } = useParams<{ workspaceId: string }>()
  const profile = useWorkspaceProviderProfile(workspaceId)

  if (profile.isPending) {
    return <Skeleton className="h-64 w-full rounded-xl" />
  }

  if (profile.isError) {
    return (
      <Alert variant="destructive">
        <AlertDescription>
          {profile.error instanceof Error
            ? profile.error.message
            : "The practice profile could not be loaded."}
          <Button
            type="button"
            variant="link"
            onClick={() => void profile.refetch()}
          >
            Retry
          </Button>
        </AlertDescription>
      </Alert>
    )
  }

  return (
    <PracticeProfileEditor
      workspaceId={workspaceId}
      initialProfile={profile.data}
    />
  )
}

function PracticeProfileEditor({
  workspaceId,
  initialProfile,
}: {
  readonly workspaceId: string
  readonly initialProfile: WorkspaceProviderProfile | null
}) {
  const save = useSaveWorkspaceProviderProfile(workspaceId)
  const [publicName, setPublicName] = useState(initialProfile?.publicName ?? "")
  const [summary, setSummary] = useState(initialProfile?.summary ?? "")
  const [validationError, setValidationError] = useState("")

  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const parsed = saveWorkspaceProviderProfileSchema.safeParse({
      publicName,
      summary,
    })
    if (!parsed.success) {
      setValidationError(
        parsed.error.issues[0]?.message ?? "Check the profile fields."
      )
      return
    }
    setValidationError("")
    save.mutate({
      profile: initialProfile,
      ...parsed.data,
    })
  }

  return (
    <form onSubmit={submit} className="space-y-4">
      <SectionCard title="Basic information">
        <div className="grid gap-5 sm:grid-cols-2">
          <FormField id="practice-name" label="Practice name">
            <Input
              id="practice-name"
              name="publicName"
              value={publicName}
              onChange={(event) => setPublicName(event.target.value)}
              maxLength={150}
              required
            />
          </FormField>
          <FormField id="practice-email" label="Contact email">
            <Input id="practice-email" name="email" type="email" disabled />
          </FormField>
          <FormField id="practice-phone" label="Phone number">
            <Input id="practice-phone" name="phone" type="tel" disabled />
          </FormField>
          <FormField id="practice-website" label="Website">
            <Input id="practice-website" name="website" type="url" disabled />
          </FormField>
          <FormField
            id="practice-address"
            label="Practice address"
            className="sm:col-span-2"
          >
            <Textarea id="practice-address" name="address" rows={3} disabled />
          </FormField>
          <FormField
            id="practice-about"
            label="About the practice"
            className="sm:col-span-2"
          >
            <Textarea
              id="practice-about"
              name="summary"
              rows={4}
              value={summary}
              onChange={(event) => setSummary(event.target.value)}
              maxLength={2000}
            />
          </FormField>
        </div>
        <p className="text-sm text-muted-foreground">
          The profile API saves the public name and summary only. Contact email,
          phone, website, and address are not stored by this API.
        </p>
        <Button
          loading={save.isPending}
          type="submit"
          disabled={save.isPending}
          className="self-start"
        >
          {save.isPending ? "Saving…" : "Save profile"}
        </Button>
        {validationError ? (
          <p role="alert" className="text-sm text-destructive">
            {validationError}
          </p>
        ) : null}
        {save.isSuccess ? (
          <p role="status" className="text-sm text-primary">
            Practice profile saved.
          </p>
        ) : null}
        {save.isError ? (
          <p role="alert" className="text-sm text-destructive">
            {save.error instanceof ApiError && save.error.status === 423
              ? "Confirm your password in Account, then try saving again."
              : save.error instanceof Error
                ? save.error.message
                : "The practice profile could not be saved."}
          </p>
        ) : null}
      </SectionCard>
    </form>
  )
}
