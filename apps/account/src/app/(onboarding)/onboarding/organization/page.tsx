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

export default function OnboardingOrganizationPage() {
  const router = useRouter()
  const [name, setName] = useState("")
  const [slug, setSlug] = useState("")
  const [organizationType, setOrganizationType] = useState("clinic")
  const [facilityName, setFacilityName] = useState("")
  const [facilityCity, setFacilityCity] = useState("")
  const [pending, setPending] = useState(false)
  const [error, setError] = useState<string | null>(null)

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setPending(true)
    setError(null)

    try {
      await apiClient.platform.identity.enrollOrganization({
        name,
        slug,
        organizationType: organizationType as
          | "hospital"
          | "clinic"
          | "diagnostic_center"
          | "pharmacy"
          | "telehealth",
        facility: facilityName.trim()
          ? { name: facilityName.trim(), city: facilityCity.trim() || null }
          : undefined,
      })
      router.push(routes.onboarding.complete)
    } catch (err) {
      setError(
        err instanceof ApiError
          ? err.message
          : "Could not register organization."
      )
      setPending(false)
    }
  }

  return (
    <Card className="w-full max-w-md">
      <CardHeader>
        <Badge variant="secondary" className="w-fit">
          Step 2 of 2 · Organization
        </Badge>
        <CardTitle className="mt-2 text-xl">
          Register a healthcare organization
        </CardTitle>
        <CardDescription>
          Creates an organization, default workspace, and verification request.
        </CardDescription>
      </CardHeader>
      <form onSubmit={handleSubmit} noValidate className="flex flex-col gap-6">
        <CardContent className="space-y-4">
          {error ? <StatusBanner tone="error" title={error} /> : null}
          <div className="space-y-2">
            <Label htmlFor="org-name">Organization name</Label>
            <Input
              id="org-name"
              required
              disabled={pending}
              value={name}
              onChange={(e) => {
                setName(e.target.value)
                if (!slug) {
                  setSlug(
                    e.target.value
                      .toLowerCase()
                      .replace(/[^a-z0-9]+/g, "-")
                      .replace(/^-|-$/g, "")
                  )
                }
              }}
            />
          </div>
          <div className="space-y-2">
            <Label htmlFor="org-slug">URL slug</Label>
            <Input
              id="org-slug"
              required
              placeholder="dhaka-care-clinic"
              disabled={pending}
              value={slug}
              onChange={(e) => setSlug(e.target.value)}
            />
          </div>
          <div className="space-y-2">
            <Label htmlFor="org-type">Organization type</Label>
            <Select
              value={organizationType}
              onValueChange={(v) => setOrganizationType(v ?? "clinic")}
              disabled={pending}
            >
              <SelectTrigger id="org-type">
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="hospital">Hospital</SelectItem>
                <SelectItem value="clinic">Clinic</SelectItem>
                <SelectItem value="diagnostic_center">
                  Diagnostic center
                </SelectItem>
                <SelectItem value="pharmacy">Pharmacy</SelectItem>
                <SelectItem value="telehealth">Telehealth</SelectItem>
              </SelectContent>
            </Select>
          </div>
          <div className="space-y-2">
            <Label htmlFor="fac-name">Primary facility name (optional)</Label>
            <Input
              id="fac-name"
              disabled={pending}
              value={facilityName}
              onChange={(e) => setFacilityName(e.target.value)}
            />
          </div>
          <div className="space-y-2">
            <Label htmlFor="fac-city">City (optional)</Label>
            <Input
              id="fac-city"
              disabled={pending}
              value={facilityCity}
              onChange={(e) => setFacilityCity(e.target.value)}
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
            {pending ? "Registering..." : "Create organization"}
          </Button>
        </CardFooter>
      </form>
    </Card>
  )
}
