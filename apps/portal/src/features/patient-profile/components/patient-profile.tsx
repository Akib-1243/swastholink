import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getPatientProfile } from "../api/get-patient-profile"
import { PatientProfileEditor } from "./patient-profile-editor"

export async function PatientProfile() {
  const patient = await getPatientProfile().catch(() => null)

  if (patient === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your profile could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={buttonVariants({ variant: "outline", size: "sm" })}
            href={routes.settings.profile}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  return <PatientProfileEditor key={patient.id} initialPatient={patient} />
}
