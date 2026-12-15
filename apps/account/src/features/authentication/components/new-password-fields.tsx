import { PasswordInput } from "@swastholink/ui/components/password-input"
import { FormField } from "@/components/shared"

/** The new password and its confirmation. The API enforces the password rules. */
export function NewPasswordFields({
  idPrefix,
  label,
  confirmLabel,
  hint,
  error,
  disabled,
  password,
  confirmation,
  onPasswordChange,
  onConfirmationChange,
}: {
  readonly idPrefix: string
  readonly label: string
  readonly confirmLabel: string
  readonly hint?: string
  readonly error?: string
  readonly disabled: boolean
  readonly password: string
  readonly confirmation: string
  readonly onPasswordChange: (value: string) => void
  readonly onConfirmationChange: (value: string) => void
}) {
  const shared = {
    autoComplete: "new-password",
    minLength: 15,
    maxLength: 72,
    required: true,
    disabled,
  }
  const passwordId = `${idPrefix}-password`
  const confirmationId = `${idPrefix}-confirm`

  return (
    <>
      <FormField id={passwordId} label={label} hint={hint} error={error}>
        <PasswordInput
          {...shared}
          id={passwordId}
          value={password}
          onChange={(e) => onPasswordChange(e.target.value)}
        />
      </FormField>
      <FormField id={confirmationId} label={confirmLabel}>
        <PasswordInput
          {...shared}
          id={confirmationId}
          value={confirmation}
          onChange={(e) => onConfirmationChange(e.target.value)}
        />
      </FormField>
    </>
  )
}
