"use client"

import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Switch } from "@swastholink/ui/components/switch"
import { useState } from "react"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import { WeeklyHoursFields } from "@/components/shared/weekly-hours-fields"
import { closedWeek, countOpenDays } from "@/lib/utils/weekly-hours"

const slotMinutes = [15, 20, 30, 45, 60]

export function PracticeScheduleForm() {
  const [hours, setHours] = useState(closedWeek)
  const [hasBreak, setHasBreak] = useState(false)

  return (
    <div className="grid items-start gap-6 lg:grid-cols-[1fr_20rem]">
      <SectionCard
        title="Operating hours"
        description={`Open ${countOpenDays(hours)} of 7 days`}
      >
        <WeeklyHoursFields hours={hours} onChange={setHours} />
        <Button disabled className="self-start">
          Save schedule
        </Button>
      </SectionCard>
      <SectionCard title="Appointment preferences">
        <FormField id="slot-length" label="Default slot duration">
          <NativeSelect id="slot-length" name="slotLength" defaultValue="30">
            {slotMinutes.map((minutes) => (
              <NativeSelectOption key={minutes} value={String(minutes)}>
                {minutes} minutes
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>
        <Label className="justify-between">
          Add a break period
          <Switch checked={hasBreak} onCheckedChange={setHasBreak} />
        </Label>
        {hasBreak ? (
          <FormField id="break-start" label="Break starts at">
            <Input
              id="break-start"
              name="breakStart"
              type="time"
              defaultValue="13:00"
            />
          </FormField>
        ) : null}
      </SectionCard>
    </div>
  )
}
