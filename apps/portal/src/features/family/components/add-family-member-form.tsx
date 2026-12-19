"use client"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import { Checkbox } from "@swastholink/ui/components/checkbox"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { useRouter } from "next/navigation"
import { useState, type FormEvent } from "react"
import { useCreateFamilyMember } from "../hooks/use-create-family-member"
import { familyMemberCreateSchema } from "../schemas/family-member-create"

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
    <Card className="border-border/70 bg-card/90 shadow-sm">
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
              {fieldErrors.displayName && (
                <p id="family-display-name-error" role="alert">
                  {fieldErrors.displayName}
                </p>
              )}
            </div>

            <div className="space-y-2">
              <Label htmlFor="family-relationship">Relationship</Label>
              <NativeSelect
                id="family-relationship"
                name="relationshipType"
                defaultValue="parent"
                className="min-h-11 w-full rounded-md border border-input bg-background px-3 text-sm sm:min-h-9"
                aria-invalid={Boolean(fieldErrors.relationshipType)}
              >
                <NativeSelectOption value="spouse">Spouse</NativeSelectOption>
                <NativeSelectOption value="parent">Parent</NativeSelectOption>
                <NativeSelectOption value="child">Child</NativeSelectOption>
                <NativeSelectOption value="sibling">Sibling</NativeSelectOption>
                <NativeSelectOption value="guardian">Guardian</NativeSelectOption>
                <NativeSelectOption value="caregiver">Caregiver</NativeSelectOption>
                <NativeSelectOption value="other">Other</NativeSelectOption>
              </NativeSelect>
              {fieldErrors.relationshipType && (
                <p role="alert">{fieldErrors.relationshipType}</p>
              )}
            </div>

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
              {fieldErrors.phone && (
                <p id="family-phone-error" role="alert">
                  {fieldErrors.phone}
                </p>
              )}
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
              {fieldErrors.email && (
                <p id="family-email-error" role="alert">
                  {fieldErrors.email}
                </p>
              )}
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

            <div className="flex min-h-11 items-center gap-3 rounded-xl border border-border/70 bg-muted/30 p-3">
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

            <div className="flex min-h-11 items-center gap-3 rounded-xl border border-border/70 bg-muted/30 p-3">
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

            {problem && <p role="alert">{problem}</p>}
            {saved && <p role="status">Family member added.</p>}

            <Button type="submit" className="min-h-11 sm:min-h-9">
              {create.isPending ? "Saving..." : "Add family member"}
            </Button>
          </fieldset>
        </form>
      </CardContent>
    </Card>
  )
}
