import { Button } from "@swastholink/ui/components/button"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import type { FormEvent } from "react"
import { platformRoles } from "../utils/platform-roles"
import type { RoleChange } from "../types/user-management"

export function RoleChangeForm({
  disabled,
  onSubmit,
}: {
  readonly disabled: boolean
  readonly onSubmit: (change: RoleChange) => void
}) {
  function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const values = new FormData(event.currentTarget)
    onSubmit({
      operation: values.get("operation") === "grant" ? "grant" : "revoke",
      role: String(values.get("role")),
    })
  }

  return (
    <form onSubmit={handleSubmit} className="flex flex-wrap items-center gap-2">
      <NativeSelect name="operation" aria-label="Role action">
        <NativeSelectOption value="grant">Grant</NativeSelectOption>
        <NativeSelectOption value="revoke">Revoke</NativeSelectOption>
      </NativeSelect>
      <NativeSelect name="role" aria-label="Platform role">
        {platformRoles.map((role) => (
          <NativeSelectOption key={role.value} value={role.value}>
            {role.label}
          </NativeSelectOption>
        ))}
      </NativeSelect>
      <Button type="submit" variant="outline" disabled={disabled}>
        Apply
      </Button>
    </form>
  )
}
