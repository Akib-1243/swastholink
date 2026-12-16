import { buttonVariants } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"
import { PatientList, PatientSummary } from "@/features/patient-management"

export const metadata: Metadata = { title: "Patient directory" }

export default async function PatientDirectoryPage({
  params,
}: {
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Patient directory"
        description="Patients connected to this workspace."
        actions={
          <Link
            href={routes.workspaceScoped.patients.registration(workspaceId)}
            className={buttonVariants()}
          >
            Register patient
          </Link>
        }
      />
      <PatientSummary />
      <PatientList workspaceId={workspaceId} />
    </>
  )
}
