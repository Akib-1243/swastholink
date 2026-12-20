import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared"

/** Asks for the current password again after a 403 from a two-step verification change. */
export function MfaPasswordConfirmation({
  busy,
  onConfirm,
}: {
  readonly busy: boolean
  readonly onConfirm: (password: string) => Promise<boolean>
}) {
  const [password, setPassword] = useState("")
  const [submitting, setSubmitting] = useState(false)

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setSubmitting(true)
    const confirmed = await onConfirm(password)
    setSubmitting(false)
    if (confirmed) setPassword("")
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Confirm your password</CardTitle>
        <CardDescription>
          For your security, two-step settings need your password confirmed
          again after a while.
        </CardDescription>
      </CardHeader>
      <form onSubmit={handleSubmit} noValidate>
        <CardContent className="space-y-4">
          <FormField id="mfa-current-password" label="Current password">
            <PasswordInput
              id="mfa-current-password"
              autoComplete="current-password"
              required
              disabled={busy || submitting}
              value={password}
              onChange={(e) => setPassword(e.target.value)}
            />
          </FormField>
          <Button type="submit" variant="outline" disabled={busy || submitting}>
            {submitting ? "Confirming..." : "Confirm password"}
          </Button>
        </CardContent>
      </form>
    </Card>
  )
}
