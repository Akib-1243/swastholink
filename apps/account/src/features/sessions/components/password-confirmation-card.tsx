import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Label } from "@swastholink/ui/components/label"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { useState, type FormEvent } from "react"

export function PasswordConfirmationCard({
  pending,
  onConfirm,
  description = "Recent authentication is required before revoking sessions.",
}: {
  readonly pending: boolean
  readonly onConfirm: (password: string) => Promise<void>
  readonly description?: string
}) {
  const [password, setPassword] = useState("")

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    await onConfirm(password)
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Confirm your password</CardTitle>
        <CardDescription>{description}</CardDescription>
      </CardHeader>
      <form onSubmit={submit} noValidate>
        <CardContent className="flex flex-col gap-3 sm:flex-row sm:items-end">
          <div className="flex-1 space-y-2">
            <Label htmlFor="stepup-password">Current password</Label>
            <PasswordInput
              id="stepup-password"
              autoComplete="current-password"
              required
              disabled={pending}
              value={password}
              onChange={(e) => setPassword(e.target.value)}
            />
          </div>
          <Button loading={pending} type="submit" disabled={pending}>
            {pending ? "Confirming..." : "Confirm password"}
          </Button>
        </CardContent>
      </form>
    </Card>
  )
}
