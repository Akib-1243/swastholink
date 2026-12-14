"use client"

import { ApiError } from "@swastholink/api-client"
import { Badge } from "@swastholink/ui/components/badge"
import { Button, ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@swastholink/ui/components/select"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useRouter } from "next/navigation"
import { useState, type FormEvent } from "react"
import { apiClient } from "@/lib/api/client"
import { routes } from "@/lib/routes"

export default function OnboardingPatientPage() {
  const router = useRouter()
  const [displayName, setDisplayName] = useState("")
  const [birthDate, setBirthDate] = useState("")
  const [gender, setGender] = useState<string>("unknown")
  const [pending, setPending] = useState(false)
  const [error, setError] = useState<string | null>(null)

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setPending(true)
    setError(null)

    try {
      await apiClient.platform.identity.enrollPatient({
        displayName,
        birthDate: birthDate || null,
        administrativeGender: gender as
          | "female"
          | "male"
          | "other"
          | "unknown",
      })
      router.push(routes.onboarding.complete)
    } catch (err) {
      setError(
        err instanceof ApiError
          ? err.message
          : "Could not complete patient enrollment."
      )
      setPending(false)
    }
  }

  return (
    <Card className="w-full max-w-md">
      <CardHeader>
        <Badge variant="secondary" className="w-fit">
          Step 2 of 2 · Patient
        </Badge>
        <CardTitle className="mt-2 text-xl">Patient enrollment</CardTitle>
        <CardDescription>
          Create your personal health profile. Use synthetic data only.
        </CardDescription>
      </CardHeader>
      <form onSubmit={handleSubmit} noValidate className="flex flex-col gap-6">
        <CardContent className="space-y-4">
          {error ? <StatusBanner tone="error" title={error} /> : null}
          <div className="space-y-2">
            <Label htmlFor="patient-name">Display name</Label>
            <Input
              id="patient-name"
              required
              maxLength={150}
              disabled={pending}
              value={displayName}
              onChange={(e) => setDisplayName(e.target.value)}
            />
          </div>
          <div className="space-y-2">
            <Label htmlFor="patient-dob">Date of birth (optional)</Label>
            <Input
              id="patient-dob"
              type="date"
              disabled={pending}
              value={birthDate}
              onChange={(e) => setBirthDate(e.target.value)}
            />
          </div>
          <div className="space-y-2">
            <Label htmlFor="patient-gender">
              Administrative gender (optional)
            </Label>
            <Select
              value={gender}
              onValueChange={(v) => setGender(v ?? "unknown")}
              disabled={pending}
            >
              <SelectTrigger id="patient-gender">
                <SelectValue placeholder="Select gender" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="female">Female</SelectItem>
                <SelectItem value="male">Male</SelectItem>
                <SelectItem value="other">Other</SelectItem>
                <SelectItem value="unknown">Prefer not to say</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </CardContent>
        <CardFooter className="flex justify-between gap-2">
          <ButtonLink
            href={routes.onboarding.accountType}
            variant="outline"
            size="sm"
          >
            Back
          </ButtonLink>
          <Button type="submit" disabled={pending}>
            {pending ? "Enrolling..." : "Complete patient setup"}
          </Button>
        </CardFooter>
      </form>
    </Card>
  )
}
