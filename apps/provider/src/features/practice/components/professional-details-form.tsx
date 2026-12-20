"use client"

import { ApiError } from "@swastholink/api-client"
import type { Professional } from "@swastholink/contracts"
import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { Button } from "@swastholink/ui/components/button"
import { Checkbox } from "@swastholink/ui/components/checkbox"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { Switch } from "@swastholink/ui/components/switch"
import { Textarea } from "@swastholink/ui/components/textarea"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import {
  useMyProfessional,
  useSaveProfessionalDetails,
} from "../hooks/use-practice-details"
import { professionalDetailsSchema } from "../schemas/practice-details"

const LANGUAGES = [
  { code: "bn", label: "Bangla" },
  { code: "en", label: "English" },
  { code: "hi", label: "Hindi" },
  { code: "ur", label: "Urdu" },
  { code: "ar", label: "Arabic" },
] as const

/** The signed-in professional's public details. Hidden for people without a professional profile. */
export function ProfessionalDetailsForm() {
  const professional = useMyProfessional()
  if (professional.isPending)
    return <Skeleton className="h-64 w-full rounded-xl" />
  if (professional.isError) {
    return (
      <Alert variant="destructive">
        <AlertDescription>
          Your professional profile could not be loaded.
          <Button
            type="button"
            variant="link"
            onClick={() => void professional.refetch()}
          >
            Retry
          </Button>
        </AlertDescription>
      </Alert>
    )
  }
  if (!professional.data) return null
  return (
    <ProfessionalDetailsEditor
      key={professional.data.version}
      professional={professional.data}
    />
  )
}

function ProfessionalDetailsEditor({
  professional,
}: {
  readonly professional: Professional
}) {
  const save = useSaveProfessionalDetails()
  const [bio, setBio] = useState(professional.bio ?? "")
  const [qualifications, setQualifications] = useState(
    professional.qualificationsSummary ?? ""
  )
  const [since, setSince] = useState(
    professional.practiceSinceYear ? String(professional.practiceSinceYear) : ""
  )
  const [gender, setGender] = useState<string>(professional.publicGender ?? "")
  const [languages, setLanguages] = useState<string[]>([
    ...(professional.languages ?? []),
  ])
  const [registrationPublic, setRegistrationPublic] = useState(
    professional.registrationPublic ?? false
  )
  const [error, setError] = useState("")

  function toggleLanguage(code: string, on: boolean) {
    setLanguages((current) =>
      on ? [...current, code] : current.filter((item) => item !== code)
    )
  }

  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const parsed = professionalDetailsSchema.safeParse({
      bio,
      qualificationsSummary: qualifications,
      practiceSinceYear: since,
      publicGender: gender,
      languages,
      registrationPublic,
    })
    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? "Check the profile fields.")
      return
    }
    setError("")
    save.mutate({ professional, details: parsed.data })
  }

  return (
    <form onSubmit={submit}>
      <SectionCard title={`Your public profile: ${professional.publicName}`}>
        <p className="text-sm text-muted-foreground">
          Patients see these details on your public page. They are optional and
          do not need a new review.
        </p>
        <div className="grid gap-5 sm:grid-cols-2">
          <FormField
            id="pro-bio"
            label="About you"
            className="sm:col-span-2"
            hint="What you treat and how you work, in plain words."
          >
            <Textarea
              id="pro-bio"
              rows={5}
              maxLength={2000}
              value={bio}
              onChange={(event) => setBio(event.target.value)}
            />
          </FormField>
          <FormField
            id="pro-qualifications"
            label="Qualifications"
            className="sm:col-span-2"
            hint="For example: MBBS (DMC), FCPS (Medicine)"
          >
            <Input
              id="pro-qualifications"
              maxLength={500}
              value={qualifications}
              onChange={(event) => setQualifications(event.target.value)}
            />
          </FormField>
          <FormField id="pro-since" label="Practising since (year)">
            <Input
              id="pro-since"
              inputMode="numeric"
              placeholder="2012"
              maxLength={4}
              value={since}
              onChange={(event) =>
                setSince(event.target.value.replace(/\D/g, ""))
              }
            />
          </FormField>
          <FormField id="pro-gender" label="Gender shown to patients">
            <NativeSelect
              id="pro-gender"
              value={gender}
              onChange={(event) => setGender(event.target.value)}
            >
              <NativeSelectOption value="">Do not show</NativeSelectOption>
              <NativeSelectOption value="female">Female</NativeSelectOption>
              <NativeSelectOption value="male">Male</NativeSelectOption>
              <NativeSelectOption value="other">Other</NativeSelectOption>
            </NativeSelect>
          </FormField>
          <fieldset className="space-y-2 sm:col-span-2">
            <legend className="text-sm font-medium">
              Languages you consult in
            </legend>
            <div className="flex flex-wrap gap-4">
              {LANGUAGES.map((language) => (
                <label
                  key={language.code}
                  className="flex items-center gap-2 text-sm"
                >
                  <Checkbox
                    checked={languages.includes(language.code)}
                    onCheckedChange={(checked) =>
                      toggleLanguage(language.code, checked === true)
                    }
                  />
                  {language.label}
                </label>
              ))}
            </div>
          </fieldset>
          <label className="flex items-center justify-between gap-4 rounded-xl bg-muted/40 p-4 text-sm sm:col-span-2">
            <span>
              <span className="font-medium">Show my registration number</span>
              <span className="block text-muted-foreground">
                Patients can check it with the medical council.
              </span>
            </span>
            <Switch
              checked={registrationPublic}
              onCheckedChange={setRegistrationPublic}
            />
          </label>
        </div>
        <Button
          type="submit"
          loading={save.isPending}
          disabled={save.isPending}
          className="self-start"
        >
          {save.isPending ? "Saving…" : "Save public details"}
        </Button>
        {error ? (
          <p role="alert" className="text-sm text-destructive">
            {error}
          </p>
        ) : null}
        {save.isSuccess ? (
          <p role="status" className="text-sm text-primary">
            Public details saved.
          </p>
        ) : null}
        {save.isError ? (
          <p role="alert" className="text-sm text-destructive">
            {save.error instanceof ApiError && save.error.status === 409
              ? "Someone changed this profile meanwhile. Reload the page and try again."
              : save.error instanceof ApiError && save.error.status === 423
                ? "Confirm your password in Account, then try again."
                : "The details could not be saved."}
          </p>
        ) : null}
      </SectionCard>
    </form>
  )
}
