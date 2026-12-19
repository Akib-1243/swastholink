"use client"

import { ApiError } from "@swastholink/api-client"
import type { Patient } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { useState, type FormEvent } from "react"
import { useUpdatePatientProfile } from "../hooks/use-update-patient-profile"
import { patientProfileUpdateSchema } from "../schemas/patient-profile-update"
import { PatientPhoto } from "./patient-photo"
import { PatientProfileDetails } from "./patient-profile-details"

export function PatientProfileEditor({
  initialPatient,
}: {
  readonly initialPatient: Patient
}) {
  const [patient, setPatient] = useState(initialPatient)
  const [editing, setEditing] = useState(false)
  const [saved, setSaved] = useState(false)

  function startEditing() {
    setSaved(false)
    setEditing(true)
  }

  return (
    <div className="grid items-start gap-5 xl:grid-cols-[minmax(17rem,0.75fr)_minmax(0,1.25fr)]">
      <PatientPhoto id={patient.id} />
      <div className="space-y-5">
        {saved && (
          <p
            role="status"
            className="rounded-xl border border-success/30 bg-success/10 px-4 py-3 text-sm font-medium text-success"
          >
            Patient profile saved.
          </p>
        )}
        <PatientProfileDetails
          patient={patient}
          action={
            !editing ? (
              <Button
                type="button"
                variant="outline"
                className="min-h-11"
                onClick={startEditing}
              >
                Edit personal details
              </Button>
            ) : undefined
          }
        />
        {editing && (
          <EditPatientProfile
            patient={patient}
            onCancel={() => setEditing(false)}
            onSaved={(updated) => {
              setPatient(updated)
              setEditing(false)
              setSaved(true)
            }}
          />
        )}
      </div>
    </div>
  )
}

function EditPatientProfile({
  patient,
  onCancel,
  onSaved,
}: {
  readonly patient: Patient
  readonly onCancel: () => void
  readonly onSaved: (patient: Patient) => void
}) {
  const update = useUpdatePatientProfile()
  const [problem, setProblem] = useState("")
  const [conflict, setConflict] = useState(false)
  const [fieldErrors, setFieldErrors] = useState<
    Record<string, string | undefined>
  >({})

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (update.isPending || conflict) return
    setProblem("")
    setFieldErrors({})
    const fields = new FormData(event.currentTarget)
    const parsed = patientProfileUpdateSchema.safeParse({
      displayName: fields.get("displayName"),
      birthDate: fields.get("birthDate") || null,
      administrativeGender: fields.get("administrativeGender") || null,
    })

    if (!parsed.success) {
      setProblem(
        parsed.error.issues[0]?.message ?? "Check your personal details."
      )
      return
    }

    try {
      onSaved(
        await update.mutateAsync({
          ...parsed.data,
          id: patient.id,
          version: patient.version,
        })
      )
    } catch (error) {
      if (error instanceof ApiError && error.status === 409) {
        setConflict(true)
        setProblem(
          "Your patient profile changed. Reload the page to see the latest details before editing again."
        )
      } else if (error instanceof ApiError && error.status === 422) {
        const fields = {
          displayName: error.fieldErrors?.displayName?.[0],
          birthDate: error.fieldErrors?.birthDate?.[0],
          administrativeGender: error.fieldErrors?.administrativeGender?.[0],
        }
        setFieldErrors(fields)
        // Only surface a summary for messages that no field already shows.
        const shown = new Set(Object.values(fields).filter(Boolean))
        const summary = Object.values(error.fieldErrors ?? {})
          .flat()
          .find((message) => !shown.has(message))
        setProblem(summary ?? "")
      } else if (
        error instanceof ApiError &&
        (error.status === 401 || error.status === 419)
      ) {
        setProblem("Your session expired. Sign in again to save changes.")
      } else {
        setProblem("Your changes could not be confirmed. Please try again.")
      }
    }
  }

  return (
    <form
      className="space-y-4 rounded-2xl border border-border/70 bg-card/90 p-5 shadow-sm"
      onSubmit={submit}
      aria-label="Edit personal details"
    >
      <fieldset disabled={update.isPending} className="space-y-4">
        <div className="space-y-2">
          <Label htmlFor="patient-display-name">Patient name</Label>
          <Input
            id="patient-display-name"
            name="displayName"
            defaultValue={patient.displayName}
            required
            maxLength={150}
            aria-invalid={Boolean(fieldErrors.displayName)}
            aria-describedby={
              fieldErrors.displayName ? "patient-display-name-error" : undefined
            }
          />
          {fieldErrors.displayName && (
            <p id="patient-display-name-error" role="alert">
              {fieldErrors.displayName}
            </p>
          )}
        </div>
        <div className="space-y-2">
          <Label htmlFor="patient-birth-date">Date of birth</Label>
          <Input
            id="patient-birth-date"
            name="birthDate"
            type="date"
            defaultValue={patient.birthDate ?? ""}
            aria-invalid={Boolean(fieldErrors.birthDate)}
            aria-describedby={
              fieldErrors.birthDate ? "patient-birth-date-error" : undefined
            }
          />
          {fieldErrors.birthDate && (
            <p id="patient-birth-date-error" role="alert">
              {fieldErrors.birthDate}
            </p>
          )}
        </div>
        <div className="space-y-2">
          <Label htmlFor="patient-gender">Administrative gender</Label>
          <NativeSelect
            id="patient-gender"
            name="administrativeGender"
            defaultValue={patient.administrativeGender ?? ""}
            className="h-9 w-full rounded-md border border-input bg-background px-3 text-sm"
            aria-invalid={Boolean(fieldErrors.administrativeGender)}
            aria-describedby={
              fieldErrors.administrativeGender
                ? "patient-gender-error"
                : undefined
            }
          >
            <NativeSelectOption value="">Not provided</NativeSelectOption>
            <NativeSelectOption value="female">Female</NativeSelectOption>
            <NativeSelectOption value="male">Male</NativeSelectOption>
            <NativeSelectOption value="other">Other</NativeSelectOption>
            <NativeSelectOption value="unknown">Unknown</NativeSelectOption>
          </NativeSelect>
          {fieldErrors.administrativeGender && (
            <p id="patient-gender-error" role="alert">
              {fieldErrors.administrativeGender}
            </p>
          )}
        </div>
        {problem && <p role="alert">{problem}</p>}
        <div className="flex flex-wrap gap-2">
          <Button type="submit" disabled={conflict}>
            {update.isPending ? "Saving..." : "Save changes"}
          </Button>
          <Button type="button" variant="outline" onClick={onCancel}>
            Cancel
          </Button>
        </div>
      </fieldset>
    </form>
  )
}
