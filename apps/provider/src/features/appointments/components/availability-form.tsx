"use client"

import { Button } from "@swastholink/ui/components/button"
import { useState } from "react"
import { SectionCard } from "@/components/shared/section-card"
import { StatGrid } from "@/components/shared/stat-grid"
import { WeeklyHoursFields } from "@/components/shared/weekly-hours-fields"
import { closedWeek, countOpenDays } from "@/lib/utils/weekly-hours"

export function AvailabilityForm() {
  const [hours, setHours] = useState(closedWeek)

  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          {
            label: "Working days",
            value: `${countOpenDays(hours)} of 7`,
            icon: "calendar",
          },
          { label: "Schedule type", value: "Weekly", icon: "clock" },
          { label: "Published hours", icon: "check" },
        ]}
      />
      <SectionCard
        title="Weekly working hours"
        description="Choose the days and hours when patients can book you."
      >
        <WeeklyHoursFields hours={hours} onChange={setHours} />
        <Button disabled className="self-start">
          Save availability
        </Button>
      </SectionCard>
    </div>
  )
}
