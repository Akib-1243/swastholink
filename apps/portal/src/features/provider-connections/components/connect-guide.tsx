import { icons, type IconName } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/config/routes"

const steps: readonly { icon: IconName; title: string; text: string }[] = [
  { icon: "search", title: "Find your provider", text: "Search for the doctor, hospital or clinic you visit." },
  { icon: "link", title: "Ask to connect", text: "Send a request from their profile, or accept one they send you." },
  { icon: "shield", title: "Choose what they see", text: "A connection shares nothing by itself. You decide record access in Privacy & Consent." },
]

/** How a patient links a provider, and where to start. */
export function ConnectGuide() {
  return (
    <div className="space-y-8">
      <ol className="grid gap-4 md:grid-cols-3">
        {steps.map((step, index) => {
          const Icon = icons[step.icon]
          return (
            <li key={step.title} className="rounded-xl border bg-card p-5">
              <span className="flex size-10 items-center justify-center rounded-full bg-primary/10 text-primary">
                <Icon className="size-5" aria-hidden="true" />
              </span>
              <p className="mt-4 text-sm text-muted-foreground">Step {index + 1}</p>
              <h2 className="font-semibold">{step.title}</h2>
              <p className="mt-1 text-sm text-muted-foreground">{step.text}</p>
            </li>
          )
        })}
      </ol>
      <div className="grid gap-4 sm:grid-cols-2">
        <Link href={routes.healthcare.professionals} className="group flex items-center gap-4 rounded-xl border bg-card p-5 transition-shadow hover:shadow-md">
          <icons.stethoscope className="size-8 text-primary" aria-hidden="true" />
          <span>
            <span className="block font-semibold">Find a doctor</span>
            <span className="block text-sm text-muted-foreground">Browse verified professionals</span>
          </span>
        </Link>
        <Link href={routes.healthcare.organizations} className="group flex items-center gap-4 rounded-xl border bg-card p-5 transition-shadow hover:shadow-md">
          <icons.hospital className="size-8 text-primary" aria-hidden="true" />
          <span>
            <span className="block font-semibold">Find a hospital or clinic</span>
            <span className="block text-sm text-muted-foreground">Browse organizations near you</span>
          </span>
        </Link>
      </div>
    </div>
  )
}
