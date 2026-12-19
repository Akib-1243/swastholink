import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { icons } from "@swastholink/ui/icons"

/** Shown when the API refused or could not answer. Nothing is guessed. */
export function LoadError({ what }: { readonly what: string }) {
  return (
    <Alert variant="destructive">
      <icons.alert aria-hidden="true" />
      <AlertTitle>{what} could not be loaded</AlertTitle>
      <AlertDescription>
        Access may be restricted or the service may be unavailable. Try again
        later.
      </AlertDescription>
    </Alert>
  )
}
