import { Button } from "@swastholink/ui/components/button"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import type { FormEvent } from "react"

export function PasswordConfirmForm({
  disabled,
  onConfirm,
}: {
  readonly disabled?: boolean
  readonly onConfirm: (password: string) => void
}) {
  function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const password = String(new FormData(event.currentTarget).get("password"))
    event.currentTarget.reset()
    onConfirm(password)
  }

  return (
    <form className="grid max-w-sm gap-3" onSubmit={handleSubmit}>
      <label className="grid gap-2 text-sm">
        Current password
        <PasswordInput
          name="password"
          required
          autoComplete="current-password"
        />
      </label>
      <Button type="submit" disabled={disabled}>
        Confirm password
      </Button>
    </form>
  )
}
