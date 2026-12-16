"use client"
import { Read, moment, type Page } from "@/features/workspace/care"
import { buttonVariants } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import Link from "next/link"
import { SectionCard } from "@/components/shared/section-card"
import { routes } from "@/config/routes"

export function TodayAppointments({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  return (
    <SectionCard
      title="Today's appointments"
      description="Your patient schedule for the day"
      action={
        <Link
          href={routes.workspaceScoped.appointments.calendar(workspaceId)}
          className={buttonVariants({ variant: "outline", size: "sm" })}
        >
          View calendar
        </Link>
      }
    >
      <Read<Page<{ id: string; startsAt: string; status: string }>>
        path="appointments"
        query={{
          workspaceId,
          day: new Date().toLocaleDateString("sv-SE", {
            timeZone: "Asia/Dhaka",
          }),
          perPage: 5,
        }}
      >
        {(page) =>
          page.data.length ? (
            page.data.map((a) => (
              <Link
                className="block py-2 text-primary"
                key={a.id}
                href={"/w/" + workspaceId + "/appointments/" + a.id}
              >
                {moment(a.startsAt)} · {a.status}
              </Link>
            ))
          ) : (
            <EmptyState
              icon="calendar"
              title="No appointments to show"
              description="Appointments scheduled for today will be listed here."
            />
          )
        }
      </Read>
    </SectionCard>
  )
}
