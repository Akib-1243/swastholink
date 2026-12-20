import type {
  OffsetPage,
  PagePaginationParams,
  WebhookDelivery,
  WebhookDeliveryStatus,
} from "@swastholink/contracts"
import { clampPageSize } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/shared-services/webhooks"
const DELIVERIES_PATH = `${BASE_PATH}/deliveries`

type Body = Readonly<Record<string, unknown>>
type Filters = Record<string, string | undefined>

/**
 * Webhooks. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createSharedServicesWebhooksEndpoints(transport: Transport) {
  return {
    ...createResourceReader<unknown, Filters>(transport, BASE_PATH),
    create: <T = unknown>(body: Body) => transport.post<T>(BASE_PATH, { body }),
    disable: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/disable`, {
        body: { ...extra, version },
      }),
    enable: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/enable`, {
        body: { ...extra, version },
      }),
    rotateSecret: <T = unknown>(
      id: string,
      version: number,
      extra: Body = {}
    ) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/rotate-secret`, {
        body: { ...extra, version },
      }),
    /** The dead-letter view: deliveries of the webhooks the caller may manage. */
    deliveries: {
      list(
        params: PagePaginationParams & {
          status?: WebhookDeliveryStatus
          subscriptionId?: string
        } = {}
      ): Promise<OffsetPage<WebhookDelivery>> {
        return transport.get<OffsetPage<WebhookDelivery>>(DELIVERIES_PATH, {
          query: { ...params, perPage: clampPageSize(params.perPage) },
        })
      },
      getById(id: string): Promise<WebhookDelivery> {
        return transport.get<WebhookDelivery>(
          `${DELIVERIES_PATH}/${encodeURIComponent(id)}`
        )
      },
      /** Re-queues a failed delivery so the next dispatcher run sends it again. */
      retry(id: string): Promise<WebhookDelivery> {
        return transport.post<WebhookDelivery>(
          `${DELIVERIES_PATH}/${encodeURIComponent(id)}/retry`,
          { body: {} }
        )
      },
    },
  }
}
