import { Input } from "@swastholink/ui/components/input"
import { Switch } from "@swastholink/ui/components/switch"
import {
  weekdays,
  type DayHours,
  type WeeklyHours,
} from "@/lib/utils/weekly-hours"

/** Opening and closing time for each day of the week. */
export function WeeklyHoursFields({
  hours,
  onChange,
  disabledDays,
}: {
  readonly hours: WeeklyHours
  readonly onChange: (hours: WeeklyHours) => void
  readonly disabledDays?: ReadonlySet<keyof WeeklyHours>
}) {
  const update = (day: keyof WeeklyHours, changes: Partial<DayHours>) =>
    onChange({ ...hours, [day]: { ...hours[day], ...changes } })

  return (
    <ul className="divide-y">
      {weekdays.map((day) => {
        const { open, start, end } = hours[day]
        return (
          <li
            key={day}
            className="flex min-h-16 flex-wrap items-center gap-x-6 gap-y-3 py-3"
          >
            <div className="flex w-36 items-center gap-3">
              <Switch
                checked={open}
                onCheckedChange={(checked) => update(day, { open: checked })}
                aria-label={`Open on ${day}`}
                disabled={disabledDays?.has(day)}
              />
              <span className="font-medium">{day}</span>
            </div>
            {open ? (
              <div className="flex min-w-0 items-center gap-2 max-sm:w-full">
                <Input
                  type="time"
                  aria-label={`${day} start time`}
                  value={start}
                  disabled={disabledDays?.has(day)}
                  onChange={(event) =>
                    update(day, { start: event.target.value })
                  }
                />
                <span className="text-muted-foreground">to</span>
                <Input
                  type="time"
                  aria-label={`${day} end time`}
                  value={end}
                  disabled={disabledDays?.has(day)}
                  onChange={(event) => update(day, { end: event.target.value })}
                />
              </div>
            ) : (
              <span className="text-muted-foreground">Closed</span>
            )}
          </li>
        )
      })}
    </ul>
  )
}
