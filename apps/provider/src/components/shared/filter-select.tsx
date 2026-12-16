import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"

/** A filter beside a list. The first option is selected at the start. */
export function FilterSelect({
  label,
  name,
  options,
}: {
  readonly label: string
  readonly name: string
  readonly options: readonly string[]
}) {
  return (
    <NativeSelect
      name={name}
      aria-label={label}
      className="shrink-0 max-sm:w-full"
    >
      {options.map((option) => (
        <NativeSelectOption key={option}>{option}</NativeSelectOption>
      ))}
    </NativeSelect>
  )
}
