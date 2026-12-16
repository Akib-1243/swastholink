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

export function AccountTypeCard({
  accountType,
}: {
  readonly accountType: AccountType
}) {
  return (
    <Card className="flex flex-col justify-between">
      <CardHeader>
        <Badge variant="outline" className="w-fit">
          {accountType.badge}
        </Badge>
        <CardTitle className="mt-2 text-lg">{accountType.title}</CardTitle>
        <CardDescription>{accountType.description}</CardDescription>
      </CardHeader>
      <CardContent>
        <ButtonLink
          href={accountPath(accountType.href)}
          className="w-full"
          size="sm"
        >
          {accountType.cta}
        </ButtonLink>
      </CardContent>
    </Card>
  )
}
