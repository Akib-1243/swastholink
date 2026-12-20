import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { cn } from "@swastholink/ui/lib/utils"
import type {
  DirectoryFilterField,
  DirectoryQuery,
} from "../types/directory-query"
import NextForm from "next/form"
import { AutoSubmitForm } from "./auto-submit-form"
import { HiddenFilters } from "./hidden-filters"

/**
 * The filter panel: one group per filter, choices as radio buttons. On wide
 * screens it applies a choice at once; in the phone drawer it waits for Apply.
 */
export function DirectoryFacets({
  href,
  label,
  query,
  fields,
  instant,
  id,
}: {
  readonly href: string
  readonly label: string
  readonly query: DirectoryQuery
  readonly fields: readonly DirectoryFilterField[]
  /** Apply on every change instead of waiting for the Apply button. */
  readonly instant: boolean
  /** Keeps the radio ids apart when the panel is on the page twice. */
  readonly id: string
}) {
  const Form = instant ? AutoSubmitForm : NextForm
  return (
    <Form
      action={href}
      scroll={false}
      aria-label={`Filter ${label}`}
      className="flex flex-col gap-6"
    >
      <HiddenFilters query={query} omit={fields.map((field) => field.name)} />
      {fields.map((field) => (
        <fieldset key={field.name} className="space-y-2">
          <legend className="mb-2 text-sm font-semibold text-foreground">
            {field.label}
          </legend>
          {field.kind === "select" ? (
            <ul
              className={cn(
                "space-y-1",
                field.options.length > 8 && "max-h-72 overflow-y-auto pr-1"
              )}
            >
              {[{ value: "", label: field.anyLabel }, ...field.options].map(
                (option) => {
                  const optionId = `${id}-${field.name}-${option.value || "any"}`
                  const checked = (query[field.name] ?? "") === option.value
                  return (
                    <li key={option.value}>
                      <label
                        htmlFor={optionId}
                        className="flex min-h-9 cursor-pointer items-center gap-3 rounded-xl px-2 text-sm text-muted-foreground transition-colors hover:bg-muted has-checked:bg-secondary/60 has-checked:font-medium has-checked:text-foreground"
                      >
                        <Input
                          id={optionId}
                          type="radio"
                          name={field.name}
                          value={option.value}
                          defaultChecked={checked}
                          className="h-4 w-4 shrink-0 rounded-full p-0 accent-primary shadow-none"
                        />
                        {option.label}
                      </label>
                    </li>
                  )
                }
              )}
            </ul>
          ) : (
            <Input
              name={field.name}
              aria-label={field.label}
              defaultValue={query[field.name] ?? ""}
              placeholder={field.placeholder}
              maxLength={80}
            />
          )}
        </fieldset>
      ))}
      <div
        className={cn(
          "flex items-center gap-2",
          !instant && "sticky bottom-0 -mx-4 bg-popover px-4 py-3"
        )}
      >
        <Button
          type="submit"
          className={cn(instant ? "sr-only focus:not-sr-only" : "w-full")}
        >
          Apply filters
        </Button>
      </div>
    </Form>
  )
}
