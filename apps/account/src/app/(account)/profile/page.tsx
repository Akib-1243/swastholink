"use client"

import { VerifiedAction } from "@/components/verified-action"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useCallback, useEffect, useState, type FormEvent } from "react"
import { apiClient } from "@/lib/api/client"

export default function ProfilePage() {
  const [name, setName] = useState("")
  const [email, setEmail] = useState("")
  const [loading, setLoading] = useState(true)
  const [loadError, setLoadError] = useState<string | null>(null)
  const [reloadKey, setReloadKey] = useState(0)
  const [pending, setPending] = useState(false)
  const [saved, setSaved] = useState(false)
  const [error, setError] = useState<string | null>(null)

  const retry = useCallback(() => {
    setLoading(true)
    setLoadError(null)
    setReloadKey((k) => k + 1)
  }, [])

  useEffect(() => {
    let active = true
    apiClient.platform.identity
      .me()
      .then((me) => {
        if (active) {
          setName(me.name)
          setEmail(me.email)
        }
      })
      .catch(() => {
        if (active) setLoadError("Could not load your profile.")
      })
      .finally(() => {
        if (active) setLoading(false)
      })
    return () => {
      active = false
    }
  }, [reloadKey])

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setPending(true)
    setSaved(false)
    setError(null)

    try {
      const updated = await apiClient.platform.auth.updateProfile(name)
      setName(updated.identity.name)
      setSaved(true)
    } catch (err) {
      setError(
        err instanceof ApiError ? err.message : "Unable to save profile."
      )
    } finally {
      setPending(false)
    }
  }

  return (
    <div className="mx-auto max-w-2xl space-y-6">
      <PageHeader
        title="Profile"
        description="Manage your display name and verified login address."
      />
      {loading ? (
        <Skeleton className="h-56 w-full rounded-xl" />
      ) : loadError ? (
        <ErrorState description={loadError} onRetry={retry} />
      ) : (
        <Card>
          <CardHeader>
            <CardTitle className="text-base">Account details</CardTitle>
            <CardDescription>
              Used across your SwasthoLink account and workspaces.
            </CardDescription>
          </CardHeader>
          <form
            onSubmit={handleSubmit}
            noValidate
            className="flex flex-col gap-6"
          >
            <CardContent className="space-y-4">
              {saved ? (
                <StatusBanner tone="success" title="Profile saved." />
              ) : null}
              {error ? <StatusBanner tone="error" title={error} /> : null}
              <div className="space-y-2">
                <Label htmlFor="profile-name">Full name</Label>
                <Input
                  id="profile-name"
                  required
                  maxLength={150}
                  disabled={pending}
                  value={name}
                  onChange={(e) => setName(e.target.value)}
                />
              </div>
              <div className="space-y-2">
                <Label htmlFor="profile-email">Email address (read-only)</Label>
                <Input id="profile-email" value={email} disabled readOnly />
              </div>
            </CardContent>
            <CardFooter>
              <Button type="submit" disabled={pending}>
                {pending ? "Saving..." : "Save changes"}
              </Button>
            </CardFooter>
          </form>
        </Card>
      )}
      {!loading && !loadError && (
        <Card>
          <CardHeader>
            <CardTitle className="text-base">Change login email</CardTitle>
            <CardDescription>
              Verify the new address before switching. Confirmation signs you
              out on all devices.
            </CardDescription>
          </CardHeader>
          <CardContent>
            <VerifiedAction />
          </CardContent>
        </Card>
      )}
    </div>
  )
}
