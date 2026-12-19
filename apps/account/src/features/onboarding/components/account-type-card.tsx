import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { accountPath } from "@/lib/routes"
import type { AccountType } from "../utils/enrollment-options"

/** One way to use SwasthoLink: a borderless card that lifts on hover. */
export function AccountTypeCard({
  accountType,
}: {
  readonly accountType: AccountType
}) {
  return (
    <Card className="ui-feedback group flex h-full flex-col justify-between rounded-3xl transition duration-300 motion-reduce:transition-none hover:-translate-y-1 hover:shadow-xl hover:shadow-primary/10">
      <CardHeader>
        <Badge variant="secondary" className="w-fit rounded-full">
          {accountType.badge}
        </Badge>
        <CardTitle className="mt-3 text-lg">{accountType.title}</CardTitle>
        <CardDescription>{accountType.description}</CardDescription>
      </CardHeader>
      <CardContent>
        <ButtonLink
          href={accountPath(accountType.href)}
          className="w-full rounded-full"
          size="sm"
        >
          {accountType.cta}
        </ButtonLink>
      </CardContent>
    </Card>
  )
}
