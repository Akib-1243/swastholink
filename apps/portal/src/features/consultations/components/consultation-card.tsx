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
    <Card
      size="sm"
      className="border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none"
    >
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
          <VideoIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-3">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="break-words text-lg font-semibold leading-snug">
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
      <CardFooter>
        <Link
          href={routes.consultations.detail(consultation.id)}
          className={cn(
            buttonVariants({ variant: "outline", size: "sm" }),
            "min-h-11 w-full sm:min-h-8 sm:w-auto"
          )}
        >
          View consultation details
        </Link>
      </CardFooter>
    </Card>
  )
}
