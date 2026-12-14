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
import { accountPath, routes } from "@/lib/routes"

export default function OnboardingProfessionalPage() {
  const router = useRouter()
  const [publicName, setPublicName] = useState("")
  const [professionCode, setProfessionCode] = useState("physician")
  const [issuer, setIssuer] = useState("")
  const [credentialType, setCredentialType] = useState("medical_license")
  const [identifier, setIdentifier] = useState("")
  const [pending, setPending] = useState(false)
  const [error, setError] = useState<string | null>(null)

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setPending(true)
    setError(null)

    try {
      await apiClient.platform.identity.enrollProfessional({
        publicName,
        professionCode: professionCode as
          | "physician"
          | "nurse"
          | "pharmacist"
          | "dentist"
          | "lab_specialist"
          | "allied_health",
        credential: {
          issuer,
          credentialType: credentialType as
            | "medical_license"
            | "nursing_license"
            | "pharmacy_license"
            | "specialty_board",
          identifier,
        },
      })
      router.push(routes.onboarding.complete)
    } catch (err) {
      setError(
        err instanceof ApiError
          ? err.message
          : "Could not complete professional enrollment."
      )
      setPending(false)
    }
  }

  return (
    <Card className="w-full max-w-md">
      <CardHeader>
        <Badge variant="secondary" className="w-fit">
          Step 2 of 2 · Professional
        </Badge>
        <CardTitle className="mt-2 text-xl">Professional enrollment</CardTitle>
        <CardDescription>
          Submit your clinical profile and synthetic credential for platform
          verification.
        </CardDescription>
      </CardHeader>
      <form onSubmit={handleSubmit} noValidate className="flex flex-col gap-6">
        <CardContent className="space-y-4">
          {error ? <StatusBanner tone="error" title={error} /> : null}
          <div className="space-y-2">
            <Label htmlFor="prof-name">Public professional name</Label>
            <Input
              id="prof-name"
              required
              maxLength={150}
              disabled={pending}
              value={publicName}
              onChange={(e) => setPublicName(e.target.value)}
            />
          </div>
          <div className="space-y-2">
            <Label htmlFor="prof-code">Profession</Label>
            <Select
              value={professionCode}
              onValueChange={(v) => setProfessionCode(v ?? "physician")}
              disabled={pending}
            >
              <SelectTrigger id="prof-code">
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="physician">Physician</SelectItem>
                <SelectItem value="nurse">Nurse</SelectItem>
                <SelectItem value="pharmacist">Pharmacist</SelectItem>
                <SelectItem value="dentist">Dentist</SelectItem>
                <SelectItem value="lab_specialist">Lab Specialist</SelectItem>
                <SelectItem value="allied_health">Allied Health</SelectItem>
              </SelectContent>
            </Select>
          </div>
          <div className="space-y-2">
            <Label htmlFor="cred-issuer">Credential issuer</Label>
            <Input
              id="cred-issuer"
              required
              placeholder="e.g., BMDC (synthetic)"
              disabled={pending}
              value={issuer}
              onChange={(e) => setIssuer(e.target.value)}
            />
          </div>
          <div className="space-y-2">
            <Label htmlFor="cred-type">Credential type</Label>
            <Select
              value={credentialType}
              onValueChange={(v) => setCredentialType(v ?? "medical_license")}
              disabled={pending}
            >
              <SelectTrigger id="cred-type">
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="medical_license">Medical license</SelectItem>
                <SelectItem value="nursing_license">Nursing license</SelectItem>
                <SelectItem value="pharmacy_license">
                  Pharmacy license
                </SelectItem>
                <SelectItem value="specialty_board">Specialty board</SelectItem>
              </SelectContent>
            </Select>
          </div>
          <div className="space-y-2">
            <Label htmlFor="cred-id">Synthetic credential identifier</Label>
            <Input
              id="cred-id"
              required
              placeholder="SYNTH-LIC-001"
              disabled={pending}
              value={identifier}
              onChange={(e) => setIdentifier(e.target.value)}
            />
          </div>
        </CardContent>
        <CardFooter className="flex justify-between gap-2">
          <ButtonLink
            href={accountPath(routes.onboarding.accountType)}
            variant="outline"
            size="sm"
          >
            Back
          </ButtonLink>
          <Button type="submit" disabled={pending}>
            {pending ? "Submitting..." : "Submit for verification"}
          </Button>
        </CardFooter>
      </form>
    </Card>
  )
}
