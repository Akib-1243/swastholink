import { Card, CardContent } from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/config/routes"
import { siteConfig } from "@/config/site"

export function ContactChannels() {
  const MailIcon = icons.mail
  const HelpIcon = icons.help
  const AlertIcon = icons.alert
  return (
    <div className="space-y-4">
      <Card size="sm">
        <CardContent className="flex gap-3">
          <MailIcon
            className="mt-0.5 size-5 shrink-0 text-primary"
            aria-hidden="true"
          />
          <div className="space-y-1 text-sm">
            <h2 className="font-medium text-foreground">Email</h2>
            <a
              className="text-primary underline-offset-4 hover:underline"
              href={`mailto:${siteConfig.supportEmail}`}
            >
              {siteConfig.supportEmail}
            </a>
            <p className="text-muted-foreground">
              We reply to the address you give us.
            </p>
          </div>
        </CardContent>
      </Card>
      <Card size="sm">
        <CardContent className="flex gap-3">
          <HelpIcon
            className="mt-0.5 size-5 shrink-0 text-primary"
            aria-hidden="true"
          />
          <div className="space-y-1 text-sm">
            <h2 className="font-medium text-foreground">Help center</h2>
            <p className="text-muted-foreground">
              Many answers are in the{" "}
              <Link
                className="text-primary underline-offset-4 hover:underline"
                href={routes.public.help}
              >
                help center
              </Link>{" "}
              and the{" "}
              <Link
                className="text-primary underline-offset-4 hover:underline"
                href={routes.public.faq}
              >
                FAQ
              </Link>
              .
            </p>
          </div>
        </CardContent>
      </Card>
      <Card size="sm">
        <CardContent className="flex gap-3">
          <AlertIcon
            className="mt-0.5 size-5 shrink-0 text-destructive"
            aria-hidden="true"
          />
          <div className="space-y-1 text-sm">
            <h2 className="font-medium text-foreground">Medical emergency</h2>
            <p className="text-muted-foreground">
              This form is not monitored for emergencies. Call your local
              emergency number.
            </p>
          </div>
        </CardContent>
      </Card>
    </div>
  )
}
