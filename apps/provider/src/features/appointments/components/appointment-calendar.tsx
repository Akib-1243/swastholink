"use client"

import { Calendar } from "@swastholink/ui/components/calendar"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { Appointments } from "@/features/workspace"
import { useState } from "react"
import { SectionCard } from "@/components/shared/section-card"
import { formatCalendarDay } from "@/lib/utils/format"

// One time zone on the server and in the browser keeps "today" the same.
const timeZone = "Asia/Dhaka"

export function AppointmentCalendar() {
  const [day, setDay] = useState<Date>()

  return (
    <div className="grid items-start gap-6 lg:grid-cols-[auto_1fr]">
      <Card className="rounded-3xl">
        <CardContent className="items-center">
          <Calendar
            mode="single"
            timeZone={timeZone}
            selected={day}
            onSelect={setDay}
            className="[--cell-size:--spacing(8)] max-sm:p-0 min-[360px]:[--cell-size:--spacing(10)]"
          />
        </CardContent>
      </Card>
      <SectionCard
        title="Daily schedule"
        description={
          day
            ? formatCalendarDay(day, timeZone)
            : "Select a date to see its schedule."
        }
      >
        {day && (
          <Appointments
            view="calendar"
            date={day.toLocaleDateString("sv-SE", { timeZone })}
          />
        )}
      </SectionCard>
    </div>
  )
}
