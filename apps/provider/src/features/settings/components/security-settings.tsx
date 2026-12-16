import { buttonVariants } from "@swastholink/ui/components/button"
import { siteConfig } from "@/config/site"
import { SettingRow } from "./setting-row"

const links = [
  {
    title: "Account details",
    description: "Your name, email and verification.",
    path: "/identity",
  },
  {
    title: "Password",
    description: "Change the password you sign in with.",
    path: "/security/password",
  },
  {
    title: "Active sessions",
    description: "See where you are signed in, and sign out elsewhere.",
    path: "/security/sessions",
  },
] as const

/** Sign-in belongs to the account app, so these rows lead there. */
export function SecuritySettings() {
  return links.map(({ title, description, path }) => (
    <SettingRow key={path} title={title} description={description}>
      <a
        href={siteConfig.accountUrl + path}
        aria-label={`Open ${title.toLowerCase()}`}
        className={buttonVariants({ variant: "outline", size: "sm" })}
      >
        Open
      </a>
    </SettingRow>
  ))
}
