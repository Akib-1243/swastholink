import "server-only"
import type {
  OffsetPage,
  SupportTicket,
  SupportTicketDetails,
} from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { SUPPORT_TICKETS_PER_PAGE } from "../utils/support-display"

export type SupportTicketsResult =
  | { readonly status: "ok"; readonly result: OffsetPage<SupportTicket> }
  | { readonly status: "error" }

export type SupportTicketResult =
  | { readonly status: "ok"; readonly result: SupportTicketDetails }
  | { readonly status: "error" }

/** The support tickets the signed-in account raised. */
export async function getSupportTickets(params: {
  page: number
}): Promise<SupportTicketsResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.sharedServices.support.listTickets<
      OffsetPage<SupportTicket>
    >({
      page: params.page,
      perPage: SUPPORT_TICKETS_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

/** One support ticket of the signed-in account, with the messages on it. */
export async function getSupportTicket(
  id: string
): Promise<SupportTicketResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.sharedServices.support.getTicket<
      SupportTicketDetails
    >(id)
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
