"use client"

import type { AccountVerificationRequest } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import type { FormEvent } from "react"
import { useSubmit } from "@/hooks/use-submit"
import { resubmitVerification } from "../api/resubmit-verification"
import { credentialTypeOptions } from "../constants"
import type { CredentialType } from "../types/credential"

export function ResubmitVerificationForm({
  request,
  onSubmitted,
}: {
  readonly request: AccountVerificationRequest
  readonly onSubmitted: () => void
}) {
  const { pending, error, submit } = useSubmit({
    fallback: "Could not submit the request. Try again.",
    navigates: true,
  })
  const isProfessional = request.subjectType === "professional"
  const previous = request.credential

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const values = new FormData(event.currentTarget)
    const credential = isProfessional
      ? {
          issuer: String(values.get("issuer")).trim(),
          credentialType: values.get("credentialType") as CredentialType,
          identifier: String(values.get("identifier")).trim(),
        }
      : undefined
    if (await submit(() => resubmitVerification(request, credential)))
      onSubmitted()
  }

  return (
    <form className="grid max-w-md gap-4" onSubmit={handleSubmit}>
      {isProfessional ? (
        <>
          <label className="grid gap-2 text-sm font-medium">
            Credential issuer
            <Input
              name="issuer"
              required
              maxLength={150}
              defaultValue={previous?.issuer}
            />
          </label>
          <label className="grid gap-2 text-sm font-medium">
            Credential type
            <NativeSelect
              name="credentialType"
              className="w-full"
              defaultValue={previous?.credentialType}
            >
              {credentialTypeOptions.map((option) => (
                <NativeSelectOption key={option.value} value={option.value}>
                  {option.label}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </label>
          <label className="grid gap-2 text-sm font-medium">
            Synthetic credential identifier
            <Input
              name="identifier"
              required
              maxLength={120}
              defaultValue={previous?.identifier}
            />
          </label>
        </>
      ) : null}
      {error ? <StatusBanner tone="error" title={error} /> : null}
      <Button type="submit" className="justify-self-start" disabled={pending}>
        {pending ? "Submitting..." : "Submit for review again"}
      </Button>
    </form>
  )
}
