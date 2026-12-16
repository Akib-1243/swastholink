import { Button } from "@swastholink/ui/components/button"
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from "@swastholink/ui/components/dialog"
import type { IntegrationType } from "../types/integration-type"

export function IntegrationDialog({
  type,
  onClose,
}: {
  readonly type: IntegrationType | null
  readonly onClose: () => void
}) {
  return (
    <Dialog open={type !== null} onOpenChange={(open) => !open && onClose()}>
      <DialogContent>
        {type ? (
          <>
            <DialogHeader>
              <DialogTitle>{type.name}</DialogTitle>
              <DialogDescription>{type.detail}</DialogDescription>
            </DialogHeader>
            <ul className="list-disc space-y-2 pl-5 text-sm">
              <li>Credentials are kept on the server, never in the browser.</li>
              <li>Each connection needs its own settings and permissions.</li>
            </ul>
            <DialogFooter>
              <Button variant="outline" onClick={onClose}>
                Close
              </Button>
            </DialogFooter>
          </>
        ) : null}
      </DialogContent>
    </Dialog>
  )
}
