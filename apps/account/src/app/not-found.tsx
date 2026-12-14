import { ButtonLink } from "@swastholink/ui/components/button"
import { accountPath, routes } from "@/lib/routes"

export default function NotFound() {
  return (
    <main className="mx-auto flex min-h-[60vh] max-w-md flex-col items-center justify-center px-6 py-16 text-center">
      <h1 className="text-2xl font-semibold tracking-tight">Page not found</h1>
      <p className="mt-2 text-sm text-muted-foreground">
        The account page you requested does not exist or has moved.
      </p>
      <div className="mt-6 flex items-center gap-3">
        <ButtonLink href={accountPath(routes.account.overview)} size="sm">
          Go to overview
        </ButtonLink>
        <ButtonLink
          href={accountPath(routes.auth.login)}
          variant="outline"
          size="sm"
        >
          Sign in
        </ButtonLink>
      </div>
    </main>
  )
}
