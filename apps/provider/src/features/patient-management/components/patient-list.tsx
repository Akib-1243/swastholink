import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import Link from "next/link"
import { RecordTable } from "@/components/shared/record-table"
import { routes } from "@/config/routes"
import { PatientFilters } from "./patient-filters"

export function PatientList({ workspaceId }: { readonly workspaceId: string }) {
  return (
    <Card className="rounded-3xl">
      <CardContent className="gap-6">
        <PatientFilters />
        <RecordTable
          label="Patients"
          columns={["Patient", "Patient ID", "Last visit", "Record status"]}
          empty={
            <EmptyState
              icon="users"
              title="No patient records to show"
              description="Patients connected to this workspace will be listed here."
              action={
                <Link
                  href={routes.workspaceScoped.patients.connect(workspaceId)}
                  className={buttonVariants({ variant: "outline" })}
                >
                  Connect a patient
                </Link>
              }
            />
          }
        />
      </CardContent>
    </Card>
  )
}
