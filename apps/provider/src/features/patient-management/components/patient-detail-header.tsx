import Image from "next/image"
import { getPatientPhoto } from "../api/get-patient-photo"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { RouteTabs } from "@/components/navigation/route-tabs"
import { routes } from "@/config/routes"

const UserIcon = icons.user

/** Who the record belongs to, and the sections of the record. */
export async function PatientDetailHeader({
  workspaceId,
  patientId,
}: {
  readonly workspaceId: string
  readonly patientId: string
}) {
  const jpeg = await getPatientPhoto(patientId, workspaceId).catch(() => null)
  const patients = routes.workspaceScoped.patients
  const sections = [
    ["Overview", patients.profile],
    ["Timeline", patients.timeline],
    ["Encounters", patients.encounters],
    ["Health profile", patients.healthProfile],
    ["Prescriptions", patients.prescriptions],
    ["Diagnostics", patients.diagnostics],
    ["Access", patients.access],
  ] as const

  return (
    <div className="space-y-4">
      <Card size="sm">
        <CardContent className="flex-row items-center">
          <span className="flex size-10 shrink-0 items-center justify-center rounded-full bg-secondary-container text-on-secondary-container">
            {jpeg ? (
              <Image
                unoptimized
                src={`data:image/jpeg;base64,${jpeg}`}
                alt="Patient profile photo"
                width={40}
                height={40}
                className="size-10 rounded-full object-cover"
              />
            ) : (
              <UserIcon className="size-5" aria-hidden="true" />
            )}
          </span>
          <div className="min-w-0">
            <p className="font-medium">Patient record</p>
            <p className="truncate text-muted-foreground">
              Record ID: {patientId}
            </p>
          </div>
        </CardContent>
      </Card>
      <RouteTabs
        label="Patient record"
        tabs={sections.map(([label, href]) => ({
          label,
          href: href(workspaceId, patientId),
        }))}
      />
    </div>
  )
}
