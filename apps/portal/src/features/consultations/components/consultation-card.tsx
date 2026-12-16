import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardAction,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import Link from "next/link"
import { routes } from "@/config/routes"
import type { ConsultationListItem } from "../schemas/consultation-list"

export function ConsultationCard({
  consultation,
}: {
  readonly consultation: ConsultationListItem
}) {
  return (
    <li>
      <Card size="sm">
        <CardHeader>
          <CardTitle>{consultation.modality}</CardTitle>
          <CardDescription>Consultation session</CardDescription>
          <CardAction>
            <Badge variant="secondary">{consultation.status}</Badge>
          </CardAction>
        </CardHeader>
        <CardFooter>
          <Link
            className={buttonVariants({ variant: "outline", size: "sm" })}
            href={routes.consultations.detail(consultation.id)}
          >
            View consultation details
          </Link>
        </CardFooter>
      </Card>
    </li>
  )
}
