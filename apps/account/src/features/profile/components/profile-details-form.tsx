"use client"

import type { AccountIdentity } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Input } from "@swastholink/ui/components/input"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared"
import { useSubmit } from "@/hooks/use-submit"
import { updateProfile } from "../api/update-profile"

export function ProfileDetailsForm({
  profile,
}: {
  readonly profile: AccountIdentity
}) {
  const [name, setName] = useState(profile.name)
  const [saved, setSaved] = useState(false)
  const { pending, error, submit } = useSubmit({
    fallback: "Unable to save profile.",
  })

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setSaved(false)
    setSaved(
      await submit(async () => setName((await updateProfile(name)).name))
    )
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Account details</CardTitle>
        <CardDescription>
          Used across your SwasthoLink account and workspaces.
        </CardDescription>
      </CardHeader>
      <form onSubmit={handleSubmit} noValidate className="flex flex-col gap-6">
        <CardContent className="space-y-4">
          {saved ? (
            <StatusBanner tone="success" title="Profile saved." />
          ) : null}
          {error ? <StatusBanner tone="error" title={error} /> : null}
          <FormField id="profile-name" label="Full name">
            <Input
              id="profile-name"
              required
              maxLength={150}
              disabled={pending}
              value={name}
              onChange={(e) => setName(e.target.value)}
            />
          </FormField>
          <FormField id="profile-email" label="Email address (read-only)">
            <Input id="profile-email" value={profile.email} disabled readOnly />
          </FormField>
        </CardContent>
        <CardFooter>
          <Button type="submit" disabled={pending}>
            {pending ? "Saving..." : "Save changes"}
          </Button>
        </CardFooter>
      </form>
    </Card>
  )
}
