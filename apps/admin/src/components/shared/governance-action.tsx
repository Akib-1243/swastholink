"use client"

import { ApiError, type GovernanceReasonCode } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { useId, useState } from "react"
import { confirmPassword } from "@/lib/api/confirm-password"
import { PasswordConfirmForm } from "./password-confirm-form"

const REASONS: readonly { value: GovernanceReasonCode; label: string }[] = [
  { value: "policy_violation", label: "Breaks platform policy" },
  { value: "security_review", label: "Security review" },
  { value: "user_request", label: "Owner asked" },
  { value: "resolved", label: "Issue resolved" },
  { value: "administrative", label: "Administrative" },
]

/**
 * One platform decision that needs a recorded reason, such as suspend or
 * restore. Asks for the password again when Laravel wants a recent sign-in.
 */
export function GovernanceAction({
  label,
  confirmText,
  destructive = false,
  defaultReason,
  onSubmit,
  onDone,
}: {
  readonly label: string
  /** Shown in a browser confirm before the request; omit for none. */
  readonly confirmText?: string
  readonly destructive?: boolean
  readonly defaultReason: GovernanceReasonCode
  readonly onSubmit: (reasonCode: GovernanceReasonCode) => Promise<unknown>
  readonly onDone: (message: string) => void
}) {
  const id = useId()
  const [reason, setReason] = useState<GovernanceReasonCode>(defaultReason)
  const [busy, setBusy] = useState(false)
  const [needsPassword, setNeedsPassword] = useState(false)
  const [error, setError] = useState("")

  async function submit() {
    if (confirmText && !window.confirm(confirmText)) return
    setBusy(true)
    setError("")
    try {
      await onSubmit(reason)
      setNeedsPassword(false)
      onDone(`${label} done.`)
    } catch (failure) {
      if (
        failure instanceof ApiError &&
        (failure.status === 423 || failure.status === 428)
      ) {
        setNeedsPassword(true)
        setError("Confirm your password, then try again.")
      } else if (failure instanceof ApiError && failure.status === 409) {
        setError(
          failure.message || "This changed meanwhile. Reload and try again."
        )
      } else if (failure instanceof ApiError && failure.status === 403) {
        setError("Your role cannot make this decision.")
      } else {
        setError(
          failure instanceof Error
            ? failure.message
            : "The decision could not be saved."
        )
      }
    } finally {
      setBusy(false)
    }
  }

  return (
    <div className="space-y-2">
      <div className="flex flex-wrap items-end gap-2">
        <label
          className="grid gap-1 text-xs text-muted-foreground"
          htmlFor={`${id}-reason`}
        >
          Reason
          <NativeSelect
            id={`${id}-reason`}
            size="sm"
            value={reason}
            onChange={(event) =>
              setReason(event.target.value as GovernanceReasonCode)
            }
          >
            {REASONS.map((option) => (
              <NativeSelectOption key={option.value} value={option.value}>
                {option.label}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </label>
        <Button
          size="sm"
          variant={destructive ? "destructive" : "outline"}
          disabled={busy}
          onClick={() => void submit()}
        >
          {label}
        </Button>
      </div>
      {error ? (
        <p role="alert" className="text-sm text-destructive">
          {error}
        </p>
      ) : null}
      {needsPassword ? (
        <PasswordConfirmForm
          disabled={busy}
          onConfirm={(password) =>
            void confirmPassword(password)
              .then(() => submit())
              .catch(() => setError("That password was not accepted."))
          }
        />
      ) : null}
    </div>
  )
}
