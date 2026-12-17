import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { Consultation } from "@swastholink/contracts"
import Link from "next/link"
import { routes } from "@/config/routes"
import {
  consultationModalityLabel,
  consultationTime,
} from "../utils/consultation-display"

export function ConsultationCard({
  consultation,
}: {
  readonly consultation: Consultation
}) {
  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">
              {consultationModalityLabel(consultation.modality)}
            </h2>
          </CardTitle>
          <Badge variant="secondary" className="capitalize">
            {consultation.status.replaceAll("_", " ")}
          </Badge>
        </div>
        <CardDescription>
          Recorded {consultationTime(consultation.createdAt)}
        </CardDescription>
      </CardHeader>
      <CardFooter>
        <Link
          href={routes.consultations.detail(consultation.id)}
          className={buttonVariants({ variant: "outline", size: "sm" })}
        >
          View consultation details
        </Link>
      </CardFooter>
    </Card>
  )
}
