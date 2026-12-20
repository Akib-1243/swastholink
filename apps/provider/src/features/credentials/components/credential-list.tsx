"use client"

import type { ProfessionalCredential } from "@swastholink/contracts"
import { ApiError } from "@swastholink/api-client"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useState, type FormEvent } from "react"
import {
  createCredentialSchema,
  credentialTypes,
} from "../schemas/create-credential"
import {
  useCreateCredential,
  useProfessionalCredentials,
  useSubmitCredential,
} from "../hooks/use-professional-credentials"

function requestError(error: unknown) {
  if (error instanceof ApiError && error.fieldErrors) {
    const message = Object.values(error.fieldErrors).flat().join(" ")
    if (message) return message
  }
  return error instanceof Error
    ? error.message
    : "The request could not be completed."
}

function credentialLabel(value: ProfessionalCredential["credentialType"]) {
  return value.replaceAll("_", " ")
}

export function CredentialList() {
  const credentials = useProfessionalCredentials()
  const create = useCreateCredential()
  const submit = useSubmitCredential()
  const [validationError, setValidationError] = useState("")

  function createCredential(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const form = event.currentTarget
    const values = new FormData(form)
    const parsed = createCredentialSchema.safeParse({
      issuer: values.get("issuer"),
      credentialType: values.get("credentialType"),
      identifier: values.get("identifier"),
      expiresOn: values.get("expiresOn") || undefined,
    })
    if (!parsed.success) {
      setValidationError(
        parsed.error.issues[0]?.message ?? "Check the credential details."
      )
      return
    }

    setValidationError("")
    create.mutate(parsed.data, {
      onSuccess: () => form.reset(),
    })
  }

  if (credentials.isPending) {
    return <Skeleton className="h-52 w-full rounded-xl" />
  }

  if (credentials.isError) {
    return (
      <Card className="rounded-3xl">
        <CardContent className="space-y-3 pt-6">
          <p role="alert" className="text-sm text-destructive">
            {requestError(credentials.error)}
          </p>
          <Button
            type="button"
            variant="outline"
            onClick={() => void credentials.refetch()}
          >
            Retry
          </Button>
        </CardContent>
      </Card>
    )
  }

  return (
    <div className="space-y-6">
      <Card className="rounded-3xl">
        <CardHeader>
          <CardTitle>Add credential details</CardTitle>
          <CardDescription>
            This API stores credential metadata. It does not attach a private
            evidence document.
          </CardDescription>
        </CardHeader>
        <CardContent>
          <form
            onSubmit={createCredential}
            className="grid gap-4 sm:grid-cols-2"
          >
            <label className="grid gap-2 text-sm font-medium">
              Issuer
              <Input name="issuer" required maxLength={150} />
            </label>
            <label className="grid gap-2 text-sm font-medium">
              Credential type
              <NativeSelect name="credentialType" defaultValue="" required>
                <NativeSelectOption value="" disabled>
                  Select a type
                </NativeSelectOption>
                {credentialTypes.map((type) => (
                  <NativeSelectOption key={type} value={type}>
                    {credentialLabel(type)}
                  </NativeSelectOption>
                ))}
              </NativeSelect>
            </label>
            <label className="grid gap-2 text-sm font-medium">
              Identifier
              <Input name="identifier" required maxLength={120} />
            </label>
            <label className="grid gap-2 text-sm font-medium">
              Expiry date (optional)
              <Input name="expiresOn" type="date" />
            </label>
            {validationError || create.isError ? (
              <p
                role="alert"
                className="text-sm text-destructive sm:col-span-2"
              >
                {validationError || requestError(create.error)}
              </p>
            ) : null}
            {create.isSuccess ? (
              <p role="status" className="text-sm text-primary sm:col-span-2">
                Credential details saved.
              </p>
            ) : null}
            <Button
              loading={create.isPending}
              type="submit"
              disabled={create.isPending}
              className="sm:col-span-2 sm:justify-self-start"
            >
              {create.isPending ? "Saving…" : "Save credential details"}
            </Button>
          </form>
        </CardContent>
      </Card>

      <section aria-label="Credential records" className="space-y-3">
        <div>
          <h2 className="text-lg font-semibold">Credential records</h2>
          <p className="text-sm text-muted-foreground">
            {credentials.data.meta.total} records
          </p>
        </div>
        {credentials.data.data.length === 0 ? (
          <EmptyState
            icon="award"
            title="No credentials to show"
            description="Saved credential details will appear here."
          />
        ) : (
          <ul className="space-y-3">
            {credentials.data.data.map((credential) => (
              <li key={credential.id}>
                <Card size="sm">
                  <CardHeader>
                    <div className="flex flex-wrap items-center gap-2">
                      <CardTitle>
                        <h3>{credential.issuer}</h3>
                      </CardTitle>
                      <Badge variant="secondary">{credential.status}</Badge>
                    </div>
                    <CardDescription>
                      {credentialLabel(credential.credentialType)} ·{" "}
                      {credential.identifier}
                      {credential.expiresOn
                        ? ` · Expires ${credential.expiresOn}`
                        : ""}
                    </CardDescription>
                  </CardHeader>
                  {credential.status === "unverified" ||
                  credential.status === "rejected" ? (
                    <CardContent>
                      <Button
                        loading={submit.isPending}
                        type="button"
                        variant="outline"
                        disabled={credential.expired || submit.isPending}
                        onClick={() => submit.mutate(credential.id)}
                      >
                        {submit.isPending ? "Submitting…" : "Submit for review"}
                      </Button>
                      {submit.isError ? (
                        <p
                          role="alert"
                          className="mt-2 text-sm text-destructive"
                        >
                          {requestError(submit.error)}
                        </p>
                      ) : null}
                      {submit.isSuccess ? (
                        <p role="status" className="mt-2 text-sm text-primary">
                          Credential submitted for review.
                        </p>
                      ) : null}
                    </CardContent>
                  ) : null}
                </Card>
              </li>
            ))}
          </ul>
        )}
      </section>

      <p className="text-sm text-muted-foreground">
        Private file upload is not connected to credential review: the
        credential API has no evidence-document field or association operation.
      </p>
    </div>
  )
}
