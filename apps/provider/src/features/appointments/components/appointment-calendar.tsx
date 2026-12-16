"use client"

import { Calendar } from "@swastholink/ui/components/calendar"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { useState } from "react"
import { SectionCard } from "@/components/shared/section-card"
import { formatCalendarDay } from "@/lib/utils/format"

// One time zone on the server and in the browser keeps "today" the same.
const timeZone = "Asia/Dhaka"

export function AppointmentCalendar() {
  const [day, setDay] = useState<Date>()

  return (
    <div className="grid items-start gap-6 lg:grid-cols-[auto_1fr]">
      <Card>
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
        <EmptyState
          icon="calendar"
          title="No appointments to show"
          description="Appointments on the selected date will be listed here."
        />
      </SectionCard>
    </div>
  )
}
