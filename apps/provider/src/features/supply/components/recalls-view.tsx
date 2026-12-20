"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

/**
 * A product recall is a patient-safety event, not an inventory event.
 *
 * Three things were wrong here and all three made a recall unusable:
 *   1. the status filter offered `open · in_progress · completed`, none of which
 *      `ProductRecallStatus` can produce — it allows only `active | closed`;
 *   2. no control called the served `close` verb, so a recall stayed `active`
 *      forever;
 *   3. no creation fields were declared, so a recall could not be raised at all.
 *
 * `StoreProductRecallRequest` requires `batchId`, `reason` and `severity`
 * (`low | medium | high`), and accepts an optional `reference`. Severity is a
 * select because the server validates it against that exact list — free text
 * would answer 422.
 */
const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/recalls",
  title: "Recalls",
  singular: "recall",
  statusField: "status",
  statusOptions: ["active", "closed"],
  fields: [
    { name: "batchId", label: "Batch ID", required: true },
    {
      name: "severity",
      label: "Severity",
      kind: "select",
      required: true,
      options: [
        { value: "low", label: "Low" },
        { value: "medium", label: "Medium" },
        { value: "high", label: "High" },
      ],
    },
    {
      name: "reason",
      label: "Reason",
      kind: "textarea",
      required: true,
      maxLength: 20000,
    },
    { name: "reference", label: "Reference", maxLength: 64 },
  ],
  actions: [
    {
      label: "Close recall",
      verb: "close",
      when: ["active"],
      confirm:
        "Close this recall? Do it only once every affected batch is accounted for — closing ends the trace of what still has to be recovered.",
    },
  ],
}

export function SupplyRecallsView() {
  return <SupplyBoard config={CONFIG} />
}
