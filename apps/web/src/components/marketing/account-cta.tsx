import {
  ACCOUNT_LOGIN_PATH,
  ACCOUNT_REGISTER_PATH,
} from "@swastholink/api-client"
import { ButtonLink } from "@swastholink/ui/components/button"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { siteConfig } from "@/config/site"

export const accountLoginUrl = `${siteConfig.accountUrl}${ACCOUNT_LOGIN_PATH}`
export const accountRegisterUrl = `${siteConfig.accountUrl}${ACCOUNT_REGISTER_PATH}`

/**
 * Booking and connecting happen after sign-in, never on the public site.
 * Account's return address only accepts Account paths, so none is sent.
 */
export function AccountCta({
  title = "Sign in to book or connect",
  description = "Use your SwasthoLink account to book, message a provider or share your records with consent.",
}: {
  readonly title?: string
  readonly description?: string
}) {
  return (
    <Card size="sm">
      <CardContent className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div className="space-y-1">
          <h2 className="text-base font-medium text-foreground">{title}</h2>
          <p className="text-sm text-muted-foreground">{description}</p>
        </div>
        <div className="flex shrink-0 flex-wrap gap-2">
          <ButtonLink href={accountLoginUrl}>Sign in</ButtonLink>
          <ButtonLink variant="outline" href={accountRegisterUrl}>
            Create an account
          </ButtonLink>
        </div>
      </CardContent>
    </Card>
  )
}
