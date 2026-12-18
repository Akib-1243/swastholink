import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Security" }

const signInLinks = [
  {
    label: "Password",
    description: "Update your sign-in password.",
    href: routes.security.password,
    icon: "lock",
  },
  {
    label: "Two-step verification (MFA)",
    description: "Add an extra verification step when signing in.",
    href: routes.security.mfa,
    icon: "shield",
  },
  {
    label: "Authenticator app",
    description: "Manage time-based one-time passcodes.",
    href: routes.security.authenticator,
    icon: "smartphone",
  },
  {
    label: "Backup codes",
    description: "Generate one-time codes for emergency access.",
    href: routes.security.backupCodes,
    icon: "key",
  },
  {
    label: "Recovery",
    description: "Manage your account recovery options.",
    href: routes.security.recovery,
    icon: "refresh",
  },
] as const

const activityLinks = [
  {
    label: "Your devices",
    description: "Review browsers and devices signed in to your account.",
    href: routes.security.devices,
    icon: "monitor",
  },
  {
    label: "Active sessions",
    description: "Inspect or sign out of active sessions.",
    href: routes.security.sessions,
    icon: "monitor-smartphone",
  },
  {
    label: "Recent security activity",
    description: "Check recent sign-ins and security changes.",
    href: routes.security.activity,
    icon: "history",
  },
] as const

export default function SecurityPage() {
  return (
    <Container size="lg" padding="none" className="space-y-8">
      <PageHeader
        title="Security"
        description="Settings and recommendations to help you keep your account secure."
      />
      <section className="space-y-3" aria-labelledby="security-signin-heading">
        <h2 id="security-signin-heading" className="title-md text-ink">
          How you sign in
        </h2>
        <NavList
          label="How you sign in"
          variant="list"
          links={signInLinks}
        />
      </section>
      <section
        className="space-y-3"
        aria-labelledby="security-devices-heading"
      >
        <h2 id="security-devices-heading" className="title-md text-ink">
          Your devices and activity
        </h2>
        <NavList
          label="Your devices and activity"
          variant="list"
          links={activityLinks}
        />
      </section>
    </Container>
  )
}
