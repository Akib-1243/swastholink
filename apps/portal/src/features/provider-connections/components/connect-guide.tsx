import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons, type IconName } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/config/routes"

const steps: readonly { icon: IconName; title: string; text: string }[] = [
  {
    icon: "search",
    title: "Find your provider",
    text: "Search for the doctor, hospital or clinic you visit.",
  },
  {
    icon: "link",
    title: "Ask to connect",
    text: "Send a request from their profile, or accept one they send you.",
  },
  {
    icon: "shield",
    title: "Choose what they see",
    text: "A connection shares nothing by itself. You decide record access in Privacy & Consent.",
  },
]

const destinations: readonly {
  icon: IconName
  title: string
  text: string
  href: string
}[] = [
  {
    icon: "stethoscope",
    title: "Find a doctor",
    text: "Browse verified professionals",
    href: routes.healthcare.professionals,
  },
  {
    icon: "hospital",
    title: "Find a hospital or clinic",
    text: "Browse organizations near you",
    href: routes.healthcare.organizations,
  },
]

/** How a patient links a provider, and where to start. */
export function ConnectGuide() {
  const ChevronRight = icons["chevron-right"]

  return (
    <div className="space-y-8">
      <ol className="grid gap-4 md:grid-cols-3">
        {steps.map((step, index) => {
          const Icon = icons[step.icon]
          return (
            <li key={step.title} className="h-full">
              <Card className="h-full">
                <CardHeader className="gap-3">
                  <div className="flex items-center justify-between">
                    <span className="flex size-10 items-center justify-center rounded-full bg-primary/10 text-primary">
                      <Icon className="size-5" aria-hidden="true" />
                    </span>
                    <span className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
                      Step {index + 1}
                    </span>
                  </div>
                  <CardTitle>
                    <h2 className="text-base font-semibold">{step.title}</h2>
                  </CardTitle>
                </CardHeader>
                <CardContent>
                  <CardDescription>{step.text}</CardDescription>
                </CardContent>
              </Card>
            </li>
          )
        })}
      </ol>

      <div className="grid gap-4 sm:grid-cols-2">
        {destinations.map((destination) => {
          const Icon = icons[destination.icon]
          return (
            <Link
              key={destination.href}
              href={destination.href}
              className="group flex items-center gap-4 rounded-2xl bg-card p-5 shadow-sm shadow-foreground/5 ui-feedback outline-none hover:border-primary/40 hover:bg-primary/5 focus-visible:outline-2 focus-visible:outline-ring"
            >
              <span className="flex size-12 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                <Icon className="size-6" aria-hidden="true" />
              </span>
              <span className="min-w-0 flex-1">
                <span className="block font-semibold">{destination.title}</span>
                <span className="block text-sm text-muted-foreground">
                  {destination.text}
                </span>
              </span>
              <ChevronRight
                className="size-5 shrink-0 text-muted-foreground transition-transform group-hover:translate-x-0.5"
                aria-hidden="true"
              />
            </Link>
          )
        })}
      </div>
    </div>
  )
}
