"use client"

import {
  ApiError,
  type EnrollProfessionalPayload,
} from "@swastholink/api-client"
import type { AccountVerificationRequest } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useState, type FormEvent } from "react"
import { apiClient } from "@/lib/api/client"

type Credential = EnrollProfessionalPayload["credential"]

export function ResubmitVerification({
  request,
  onSubmitted,
}: {
  readonly request: AccountVerificationRequest
  readonly onSubmitted: () => void
}) {
  const [pending, setPending] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const previous = request.credential

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const values = new FormData(event.currentTarget)
    const credential: Credential | undefined =
      request.subjectType === "professional"
        ? {
            issuer: String(values.get("issuer")).trim(),
            credentialType: values.get(
              "credentialType"
            ) as Credential["credentialType"],
            identifier: String(values.get("identifier")).trim(),
          }
        : undefined
    // An unchanged credential is reviewed again rather than stored twice.
    const changed =
      credential &&
      (credential.issuer !== previous?.issuer ||
        credential.credentialType !== previous?.credentialType ||
        credential.identifier !== previous?.identifier)
    setPending(true)
    setError(null)
    try {
      await apiClient.platform.verification.submit(
        request.subjectType,
        request.subjectId,
        changed ? credential : undefined
      )
      onSubmitted()
    } catch (err) {
      setError(
        err instanceof ApiError
          ? err.message
          : "Could not submit the request. Try again."
      )
      setPending(false)
    }
  }

  return (
    <form className="grid max-w-md gap-4" onSubmit={submit}>
      {request.subjectType === "professional" ? (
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
              <NativeSelectOption value="medical_license">
                Medical license
              </NativeSelectOption>
              <NativeSelectOption value="nursing_license">
                Nursing license
              </NativeSelectOption>
              <NativeSelectOption value="pharmacy_license">
                Pharmacy license
              </NativeSelectOption>
              <NativeSelectOption value="specialty_board">
                Specialty board
              </NativeSelectOption>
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
