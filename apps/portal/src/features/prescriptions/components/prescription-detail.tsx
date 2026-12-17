import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getPrescription } from "../api/get-prescription"
import { PrescriptionCard } from "./prescription-card"

export async function PrescriptionDetail({
  prescriptionId,
}: {
  readonly prescriptionId: string
}) {
  const outcome = await getPrescription(prescriptionId)

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This prescription could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>
            It may not exist, or it may not be one of your own prescriptions.
          </p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.health.prescriptions}
          >
            Back to prescriptions
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  return <PrescriptionCard prescription={outcome.result} />
}
