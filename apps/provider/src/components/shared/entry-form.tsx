"use client"

import { Button } from "@swastholink/ui/components/button"
import {
  Field,
  FieldDescription,
  FieldError,
  FieldLabel,
} from "@swastholink/ui/components/field"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { Textarea } from "@swastholink/ui/components/textarea"
import { useId, useState, type FormEvent } from "react"
import { useSubmit } from "@/hooks/use-submit"

export type FormValues = Readonly<Record<string, string>>

export interface FormField {
  /** The name the API uses, so its messages appear beside the right field. */
  readonly name: string
  readonly label: string
  readonly kind?:
    "text" | "textarea" | "select" | "datetime-local" | "date" | "password"
  readonly options?: readonly {
    readonly value: string
    readonly label: string
  }[]
  readonly required?: boolean
  readonly maxLength?: number
  readonly hint?: string
  /** Hides the field while the other values do not need it. */
  readonly when?: (values: FormValues) => boolean
}

/** A form described by its fields. Hidden fields are sent as empty text. */
export function EntryForm({
  fields,
  initial = {},
  submitLabel,
  onSubmit,
  onDone,
  onCancel,
}: {
  fields: readonly FormField[]
  initial?: FormValues
  submitLabel: string
  onSubmit: (values: FormValues) => Promise<unknown>
  onDone?: () => void
  onCancel?: () => void
}) {
  const formId = useId()
  const start = () =>
    Object.fromEntries(
      fields.map((field) => [
        field.name,
        initial[field.name] ??
          (field.required ? (field.options?.[0]?.value ?? "") : ""),
      ])
    )
  const [values, setValues] = useState<FormValues>(start)
  const { pending, error, fieldErrors, submit } = useSubmit(onSubmit, {
    fallback: "This could not be saved. Try again.",
  })
  const visible = fields.filter((field) => field.when?.(values) ?? true)

  async function send(event: FormEvent) {
    event.preventDefault()
    const sent = Object.fromEntries(
      fields.map(({ name }) => [
        name,
        visible.some((field) => field.name === name)
          ? (values[name] ?? "").trim()
          : "",
      ])
    )
    if (await submit(sent)) {
      setValues(start())
      onDone?.()
    }
  }

  return (
    <form onSubmit={(event) => void send(event)} className="space-y-5 p-5">
      <div className="grid gap-5 sm:grid-cols-2">
        {visible.map((field) => {
          const id = `${formId}-${field.name}`
          const problem = fieldErrors[field.name]?.[0]
          const shared = {
            id,
            value: values[field.name] ?? "",
            required: field.required,
            disabled: pending,
            "aria-invalid": problem ? true : undefined,
            "aria-describedby":
              problem || field.hint ? `${id}-note` : undefined,
            onChange: (event: { target: { value: string } }) =>
              setValues({ ...values, [field.name]: event.target.value }),
          }
          return (
            <Field
              key={field.name}
              data-invalid={problem ? true : undefined}
              className={
                field.kind === "textarea" ? "sm:col-span-2" : undefined
              }
            >
              <FieldLabel htmlFor={id}>
                {field.label}
                {field.required ? "" : " (optional)"}
              </FieldLabel>
              {field.kind === "textarea" ? (
                <Textarea {...shared} rows={5} maxLength={field.maxLength} />
              ) : field.kind === "select" ? (
                <NativeSelect {...shared}>
                  {field.required ? null : (
                    <NativeSelectOption value="">Not set</NativeSelectOption>
                  )}
                  {field.options?.map((option) => (
                    <NativeSelectOption key={option.value} value={option.value}>
                      {option.label}
                    </NativeSelectOption>
                  ))}
                </NativeSelect>
              ) : field.kind === "password" ? (
                <PasswordInput {...shared} autoComplete="current-password" />
              ) : (
                <Input
                  {...shared}
                  type={field.kind ?? "text"}
                  maxLength={field.maxLength}
                />
              )}
              {problem ? (
                <FieldError id={`${id}-note`}>{problem}</FieldError>
              ) : field.hint ? (
                <FieldDescription id={`${id}-note`}>
                  {field.hint}
                </FieldDescription>
              ) : null}
            </Field>
          )
        })}
      </div>
      {error ? <FieldError>{error}</FieldError> : null}
      <div className="flex flex-wrap gap-2">
        <Button loading={pending} type="submit" disabled={pending}>
          {pending ? "Saving..." : submitLabel}
        </Button>
        {onCancel ? (
          <Button
            type="button"
            variant="outline"
            disabled={pending}
            onClick={onCancel}
          >
            Cancel
          </Button>
        ) : null}
      </div>
    </form>
  )
}

/** `{ a: "x" }` becomes `[{ value: "a", label: "x" }]`. */
export function optionsFrom(labels: Readonly<Record<string, string>>) {
  return Object.entries(labels).map(([value, label]) => ({ value, label }))
}
