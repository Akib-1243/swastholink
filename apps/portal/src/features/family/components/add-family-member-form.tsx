"use client"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import { Checkbox } from "@swastholink/ui/components/checkbox"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { icons } from "@swastholink/ui/icons"
import { useRouter } from "next/navigation"
import { useState, type FormEvent } from "react"
import { useCreateFamilyMember } from "../hooks/use-create-family-member"
import { familyMemberCreateSchema } from "../schemas/family-member-create"

/** A field's error line under its control. */
function FieldError({
  id,
  message,
}: {
  readonly id: string
  readonly message?: string
}) {
  if (!message) return null
  return (
    <p
      id={id}
      role="alert"
      className="flex items-start gap-1.5 text-sm text-destructive"
    >
      <icons.alert className="mt-0.5 size-4 shrink-0" aria-hidden="true" />
      {message}
    </p>
  )
}

export function AddFamilyMemberForm() {
  const router = useRouter()
  const create = useCreateFamilyMember()
  const [problem, setProblem] = useState("")
  const [saved, setSaved] = useState(false)
  const [isEmergencyContact, setIsEmergencyContact] = useState(false)
  const [isEmergencyPrimary, setIsEmergencyPrimary] = useState(false)
  const [fieldErrors, setFieldErrors] = useState<
    Record<string, string | undefined>
  >({})

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (create.isPending) return
    setProblem("")
    setSaved(false)
    setFieldErrors({})

    const fields = new FormData(event.currentTarget)
    const parsed = familyMemberCreateSchema.safeParse({
      displayName: fields.get("displayName"),
      relationshipType: fields.get("relationshipType"),
      phone: fields.get("phone") || undefined,
      email: fields.get("email") || undefined,
      isEmergencyContact,
      isEmergencyPrimary,
      notes: fields.get("notes") || undefined,
    })

    if (!parsed.success) {
      setProblem(parsed.error.issues[0]?.message ?? "Check the details.")
      return
    }

    try {
      await create.mutateAsync(parsed.data)
      setSaved(true)
      router.refresh()
    } catch (error) {
      if (error instanceof ApiError && error.status === 422) {
        setFieldErrors({
          displayName: error.fieldErrors?.displayName?.[0],
          relationshipType: error.fieldErrors?.relationshipType?.[0],
          phone: error.fieldErrors?.phone?.[0],
          email: error.fieldErrors?.email?.[0],
        })
        setProblem("Some details were not accepted. Check the form.")
      } else if (
        error instanceof ApiError &&
        (error.status === 401 || error.status === 419)
      ) {
        setProblem("Your session expired. Sign in again to save changes.")
      } else {
        setProblem("The family member could not be saved. Please try again.")
      }
    }
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle>
          <h2 className="text-base font-semibold">Add a family member</h2>
        </CardTitle>
        <CardDescription>
          Save the people you care for and who to reach in an emergency.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <form
          className="space-y-5"
          onSubmit={submit}
          aria-label="Add family member"
        >
          <fieldset disabled={create.isPending} className="space-y-5">
            <div className="space-y-2">
              <Label htmlFor="family-display-name">Name</Label>
              <Input
                id="family-display-name"
                name="displayName"
                required
                maxLength={120}
                className="min-h-11 sm:min-h-9"
                aria-invalid={Boolean(fieldErrors.displayName)}
                aria-describedby={
                  fieldErrors.displayName
                    ? "family-display-name-error"
                    : undefined
                }
              />
              <FieldError
                id="family-display-name-error"
                message={fieldErrors.displayName}
              />
            </div>

            <div className="space-y-2">
              <Label htmlFor="family-relationship">Relationship</Label>
              <NativeSelect
                id="family-relationship"
                name="relationshipType"
                defaultValue="parent"
                className="min-h-11 w-full px-3 text-sm sm:min-h-9"
                aria-invalid={Boolean(fieldErrors.relationshipType)}
              >
                <NativeSelectOption value="spouse">Spouse</NativeSelectOption>
                <NativeSelectOption value="parent">Parent</NativeSelectOption>
                <NativeSelectOption value="child">Child</NativeSelectOption>
                <NativeSelectOption value="sibling">Sibling</NativeSelectOption>
                <NativeSelectOption value="guardian">
                  Guardian
                </NativeSelectOption>
                <NativeSelectOption value="caregiver">
                  Caregiver
                </NativeSelectOption>
                <NativeSelectOption value="other">Other</NativeSelectOption>
              </NativeSelect>
              <FieldError
                id="family-relationship-error"
                message={fieldErrors.relationshipType}
              />
            </div>

            <div className="grid gap-4 sm:grid-cols-2">
              <div className="space-y-2">
                <Label htmlFor="family-phone">Phone</Label>
                <Input
                  id="family-phone"
                  name="phone"
                  type="tel"
                  maxLength={32}
                  className="min-h-11 sm:min-h-9"
                  aria-invalid={Boolean(fieldErrors.phone)}
                  aria-describedby={
                    fieldErrors.phone ? "family-phone-error" : undefined
                  }
                />
                <FieldError
                  id="family-phone-error"
                  message={fieldErrors.phone}
                />
              </div>

              <div className="space-y-2">
                <Label htmlFor="family-email">Email</Label>
                <Input
                  id="family-email"
                  name="email"
                  type="email"
                  maxLength={255}
                  className="min-h-11 sm:min-h-9"
                  aria-invalid={Boolean(fieldErrors.email)}
                  aria-describedby={
                    fieldErrors.email ? "family-email-error" : undefined
                  }
                />
                <FieldError
                  id="family-email-error"
                  message={fieldErrors.email}
                />
              </div>
            </div>

            <div className="space-y-2">
              <Label htmlFor="family-notes">Notes</Label>
              <Input
                id="family-notes"
                name="notes"
                maxLength={1000}
                className="min-h-11 sm:min-h-9"
                aria-describedby="family-notes-hint"
              />
              <p
                id="family-notes-hint"
                className="text-sm text-muted-foreground"
              >
                Anything a clinician should know, such as an allergy.
              </p>
            </div>

            <div className="space-y-2 rounded-2xl bg-muted/20 bg-muted/40 p-1">
              <div className="flex min-h-11 items-center gap-3 px-3 py-1">
                <Checkbox
                  id="family-emergency-contact"
                  checked={isEmergencyContact}
                  onCheckedChange={(checked) =>
                    setIsEmergencyContact(checked === true)
                  }
                />
                <Label htmlFor="family-emergency-contact">
                  May be contacted in an emergency
                </Label>
              </div>
              <div className="flex min-h-11 items-center gap-3 border-t border-border px-3 py-1">
                <Checkbox
                  id="family-emergency-primary"
                  checked={isEmergencyPrimary}
                  onCheckedChange={(checked) =>
                    setIsEmergencyPrimary(checked === true)
                  }
                />
                <Label htmlFor="family-emergency-primary">
                  First person to contact
                </Label>
              </div>
            </div>

            {problem && (
              <p
                role="alert"
                className="rounded-lg bg-destructive/10 px-3 py-2 text-sm text-destructive"
              >
                {problem}
              </p>
            )}
            {saved && (
              <StatusBanner tone="success" title="Family member added." />
            )}

            <Button
              loading={create.isPending}
              type="submit"
              className="min-h-11 sm:min-h-9"
            >
              {create.isPending ? "Saving..." : "Add family member"}
            </Button>
          </fieldset>
        </form>
      </CardContent>
    </Card>
  )
}
