import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import type { Consultation } from "@swastholink/contracts"
import Link from "next/link"
import { routes } from "@/config/routes"
import {
  consultationModalityLabel,
  consultationTime,
} from "../utils/consultation-display"

const VideoIcon = icons.video

export function ConsultationCard({
  consultation,
}: {
  readonly consultation: Consultation
}) {
  return (
    <Card className="ui-feedback">
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
          <VideoIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-2">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="text-base leading-snug font-semibold break-words">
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
        </div>
      </CardHeader>
      <CardFooter className="mt-auto">
        <Link
          href={routes.consultations.detail(consultation.id)}
          className={cn(
            buttonVariants({ variant: "outline", size: "sm" }),
            "min-h-11 w-full sm:min-h-8 sm:w-auto"
          )}
        >
          View consultation details
          <icons.arrow aria-hidden="true" />
        </Link>
      </CardFooter>
    </Card>
  )
}
