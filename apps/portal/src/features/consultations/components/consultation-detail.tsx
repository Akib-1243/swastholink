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
import { getConsultation } from "../api/get-consultation"
import { ConsultationCard } from "./consultation-card"

export async function ConsultationDetail({
  consultationId,
}: {
  readonly consultationId: string
}) {
  const consultation = await getConsultation(consultationId).catch(() => null)

  if (!consultation) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This consultation could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>It may not exist, or it may not be one of your consultations.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.consultations.index}
          >
            Back to consultations
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  return <ConsultationCard consultation={consultation} />
}
