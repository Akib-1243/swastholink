import {
  Field,
  FieldDescription,
  FieldLabel,
} from "@swastholink/ui/components/field"
import type { ReactNode } from "react"

/** A label above one input. Give the input the same `id`. */
export function FormField({
  id,
  label,
  hint,
  className,
  children,
}: {
  readonly id: string
  readonly label: string
  readonly hint?: string
  readonly className?: string
  readonly children: ReactNode
}) {
  return (
    <Field className={className}>
      <FieldLabel htmlFor={id}>{label}</FieldLabel>
      {children}
      {hint ? <FieldDescription>{hint}</FieldDescription> : null}
    </Field>
  )
}
