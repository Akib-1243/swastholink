import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@swastholink/ui/components/select"

export interface SelectOption<T extends string> {
  readonly value: T
  readonly label: string
}

export function OptionSelect<T extends string>({
  id,
  options,
  value,
  disabled,
  onChange,
}: {
  readonly id: string
  readonly options: readonly SelectOption<T>[]
  readonly value: T
  readonly disabled?: boolean
  readonly onChange: (value: T) => void
}) {
  return (
    <Select
      items={options}
      value={value}
      onValueChange={(next) => {
        if (next !== null) onChange(next)
      }}
      disabled={disabled}
    >
      <SelectTrigger id={id}>
        <SelectValue />
      </SelectTrigger>
      <SelectContent>
        {options.map((option) => (
          <SelectItem key={option.value} value={option.value}>
            {option.label}
          </SelectItem>
        ))}
      </SelectContent>
    </Select>
  )
}
