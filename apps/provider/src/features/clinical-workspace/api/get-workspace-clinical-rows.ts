import "server-only"
import { createServerApiClient } from "@/lib/api/server"

export type WorkspaceClinicalList = "conditions" | "carePlans" | "referrals"

export async function getWorkspaceClinicalRows(
  kind: WorkspaceClinicalList,
  workspaceId: string,
  page: number,
  patientId?: string
) {
  const client = await createServerApiClient()
  const params = { workspaceId, patientId, page, perPage: 20 }

  switch (kind) {
    case "conditions": {
      const { data, meta } = await client.clinical.conditions.list(params)
      return {
        meta,
        rows: data.map(({ record, display, clinicalStatus }) => ({
          record,
          title: display,
          status: clinicalStatus,
        })),
      }
    }
    case "carePlans": {
      const { data, meta } = await client.clinical.carePlans.list(params)
      return {
        meta,
        rows: data.map(({ record, title, status }) => ({
          record,
          title,
          status,
        })),
      }
    }
    case "referrals": {
      const { data, meta } = await client.clinical.referrals.list(params)
      return {
        meta,
        rows: data.map(({ record, recipientName, status }) => ({
          record,
          title: recipientName ? "Referral to " + recipientName : "Referral",
          status,
        })),
      }
    }
  }
}
