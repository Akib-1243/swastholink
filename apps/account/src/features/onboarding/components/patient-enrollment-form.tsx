"use client"

import { Input } from "@swastholink/ui/components/input"
import { useState } from "react"
import { FormField, OptionSelect } from "@/components/shared"
import { enrollPatient } from "../api/enroll"
import { genderOptions } from "../constants"
import { useEnrollment } from "../hooks/use-enrollment"
import type { AdministrativeGender } from "../types/enrollment"
import { EnrollmentFormCard } from "./enrollment-form-card"

export function PatientEnrollmentForm() {
  const [displayName, setDisplayName] = useState("")
  const [birthDate, setBirthDate] = useState("")
  const [gender, setGender] = useState<AdministrativeGender>("unknown")
  const { pending, error, enroll } = useEnrollment(
    "Could not complete patient enrollment."
  )

  function handleSubmit() {
    void enroll(() =>
      enrollPatient({
        displayName,
        birthDate: birthDate || null,
        administrativeGender: gender,
      })
    )
  }

  return (
    <EnrollmentFormCard
      step="Patient"
      title="Patient enrollment"
      description="Create your personal health profile. Use synthetic data only."
      submitLabel="Complete patient setup"
      pendingLabel="Enrolling..."
      error={error}
      pending={pending}
      onSubmit={handleSubmit}
    >
      <FormField id="patient-name" label="Display name">
        <Input
          id="patient-name"
          required
          maxLength={150}
          disabled={pending}
          value={displayName}
          onChange={(e) => setDisplayName(e.target.value)}
        />
      </FormField>
      <FormField id="patient-dob" label="Date of birth (optional)">
        <Input
          id="patient-dob"
          type="date"
          disabled={pending}
          value={birthDate}
          onChange={(e) => setBirthDate(e.target.value)}
        />
      </FormField>
      <FormField id="patient-gender" label="Administrative gender (optional)">
        <OptionSelect
          id="patient-gender"
          options={genderOptions}
          value={gender}
          disabled={pending}
          onChange={setGender}
        />
      </FormField>
    </EnrollmentFormCard>
  )
}
