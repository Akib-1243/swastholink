import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"

/** The client-side twin of the shared load error. */
export function LoadErrorText() {
  return (
    <Alert variant="destructive">
      <AlertTitle>Your notification settings could not be loaded</AlertTitle>
      <AlertDescription>Try again later.</AlertDescription>
    </Alert>
  )
}
