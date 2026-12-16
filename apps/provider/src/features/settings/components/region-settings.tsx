"use client"

import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { useState } from "react"
import { FormField } from "@/components/shared/form-field"
import { dateFormats, languages, timeZones } from "../utils/region-options"

export function RegionSettings() {
  const [dateFormat, setDateFormat] = useState<string>(dateFormats[0].value)
  const example = dateFormats.find(({ value }) => value === dateFormat)?.example

  return (
    <div className="grid gap-5 sm:grid-cols-2">
      <FormField id="display-language" label="Display language">
        <NativeSelect id="display-language" name="language">
          {languages.map((language) => (
            <NativeSelectOption key={language}>{language}</NativeSelectOption>
          ))}
        </NativeSelect>
      </FormField>
      <FormField id="time-zone" label="Time zone">
        <NativeSelect id="time-zone" name="timeZone">
          {timeZones.map(({ value, label }) => (
            <NativeSelectOption key={value} value={value}>
              {label}
            </NativeSelectOption>
          ))}
        </NativeSelect>
      </FormField>
      <FormField
        id="date-format"
        label="Date format"
        hint={`Example: ${example}`}
      >
        <NativeSelect
          id="date-format"
          name="dateFormat"
          value={dateFormat}
          onChange={(event) => setDateFormat(event.target.value)}
        >
          {dateFormats.map(({ value }) => (
            <NativeSelectOption key={value}>{value}</NativeSelectOption>
          ))}
        </NativeSelect>
      </FormField>
    </div>
  )
}
