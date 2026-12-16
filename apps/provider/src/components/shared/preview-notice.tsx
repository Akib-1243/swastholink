import { StatusBanner } from "@swastholink/ui/components/status-banner"

/** Shown on a screen until it reads and saves real records. */
export function PreviewNotice() {
  return (
    <StatusBanner
      title="Preview"
      description="This screen is not connected to live records yet. Nothing you enter is saved or sent."
    />
  )
}
