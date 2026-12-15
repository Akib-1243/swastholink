"use client"

import { Input } from "@swastholink/ui/components/input"
import { useState } from "react"
import { FormField, OptionSelect } from "@/components/shared"
import {
  credentialTypeOptions,
  type CredentialType,
} from "@/features/verification"
import { enrollProfessional } from "../api/enroll"
import { professionOptions } from "../constants"
import { useEnrollment } from "../hooks/use-enrollment"
import type { ProfessionCode } from "../types/enrollment"
import { EnrollmentFormCard } from "./enrollment-form-card"

export function ProfessionalEnrollmentForm() {
  const [publicName, setPublicName] = useState("")
  const [professionCode, setProfessionCode] =
    useState<ProfessionCode>("physician")
  const [issuer, setIssuer] = useState("")
  const [credentialType, setCredentialType] =
    useState<CredentialType>("medical_license")
  const [identifier, setIdentifier] = useState("")
  const { pending, error, enroll } = useEnrollment(
    "Could not complete professional enrollment."
  )

  function handleSubmit() {
    void enroll(() =>
      enrollProfessional({
        publicName,
        professionCode,
        credential: { issuer, credentialType, identifier },
      })
    )
  }

  return (
    <EnrollmentFormCard
      step="Professional"
      title="Professional enrollment"
      description="Submit your clinical profile and synthetic credential for platform verification."
      submitLabel="Submit for verification"
      pendingLabel="Submitting..."
      error={error}
      pending={pending}
      onSubmit={handleSubmit}
    >
      <FormField id="prof-name" label="Public professional name">
        <Input
          id="prof-name"
          required
          maxLength={150}
          disabled={pending}
          value={publicName}
          onChange={(e) => setPublicName(e.target.value)}
        />
      </FormField>
      <FormField id="prof-code" label="Profession">
        <OptionSelect
          id="prof-code"
          options={professionOptions}
          value={professionCode}
          disabled={pending}
          onChange={setProfessionCode}
        />
      </FormField>
      <FormField id="cred-issuer" label="Credential issuer">
        <Input
          id="cred-issuer"
          required
          placeholder="e.g., BMDC (synthetic)"
          disabled={pending}
          value={issuer}
          onChange={(e) => setIssuer(e.target.value)}
        />
      </FormField>
      <FormField id="cred-type" label="Credential type">
        <OptionSelect
          id="cred-type"
          options={credentialTypeOptions}
          value={credentialType}
          disabled={pending}
          onChange={setCredentialType}
        />
      </FormField>
      <FormField id="cred-id" label="Synthetic credential identifier">
        <Input
          id="cred-id"
          required
          placeholder="SYNTH-LIC-001"
          disabled={pending}
          value={identifier}
          onChange={(e) => setIdentifier(e.target.value)}
        />
      </FormField>
    </EnrollmentFormCard>
  )
}
