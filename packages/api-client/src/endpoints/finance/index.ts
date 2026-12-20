import {
  assertIdentifier,
  clampPageSize,
  type PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

const BILLING_PATH = "/api/v1/finance/billing"
const INVOICING_PATH = "/api/v1/finance/invoicing"
const PAYMENTS_PATH = "/api/v1/finance/payments"
const RECEIVABLES_PATH = "/api/v1/finance/receivables"

export function createFinanceEndpoints(transport: Transport) {
  return {
    /** The signed-in patient's own billing accounts. */
    listBillingAccounts<T = unknown>(
      params: PagePaginationParams = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(BILLING_PATH, {
        ...options,
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getBillingAccount<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(
        `${BILLING_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },

    /** Opens the patient's own billing account for a workspace, if it has none. */
    createBillingAccount<
      TResponse = unknown,
      TInput = Readonly<Record<string, unknown>>,
    >(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(BILLING_PATH, {
        ...options,
        body: payload,
      })
    },

    /** The invoices on the signed-in patient's own billing accounts. */
    listInvoices<T = unknown>(
      params: PagePaginationParams = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(INVOICING_PATH, {
        ...options,
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getInvoice<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(
        `${INVOICING_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },

    /** Raises an invoice on one of the patient's own billing accounts. */
    createInvoice<
      TResponse = unknown,
      TInput = Readonly<Record<string, unknown>>,
    >(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(INVOICING_PATH, {
        ...options,
        body: payload,
      })
    },

    /** The payments the signed-in patient made. */
    listPayments<T = unknown>(
      params: PagePaginationParams = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(PAYMENTS_PATH, {
        ...options,
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getPayment<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(
        `${PAYMENTS_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },

    /**
     * Starts a payment against an invoice.
     *
     * The idempotency key makes a retried request safe: the same key always
     * returns the payment that was already made.
     */
    createPaymentIntent<
      TResponse = unknown,
      TInput = Readonly<Record<string, unknown>>,
    >(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(`${PAYMENTS_PATH}/intents`, {
        ...options,
        body: payload,
      })
    },

    /**
     * The money the patient owes. A receivable is not stored: it is an
     * issued invoice minus what has been paid against it.
     */
    listReceivables<T = unknown>(
      params: PagePaginationParams = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(RECEIVABLES_PATH, {
        ...options,
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getReceivable<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(
        `${RECEIVABLES_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },
    /** Closes a billing account with nothing open and a zero balance. */
    closeBillingAccount: <T = unknown>(id: string, version: number) =>
      transport.post<T>(
        `${BILLING_PATH}/${encodeURIComponent(assertIdentifier(id))}/close`,
        {
          body: { version },
        }
      ),
    issueInvoice: <T = unknown>(id: string, version: number) =>
      transport.post<T>(
        `${INVOICING_PATH}/${encodeURIComponent(assertIdentifier(id))}/issue`,
        {
          body: { version },
        }
      ),
    voidInvoice: <T = unknown>(id: string, version: number) =>
      transport.post<T>(
        `${INVOICING_PATH}/${encodeURIComponent(assertIdentifier(id))}/void`,
        {
          body: { version },
        }
      ),
    cancelPayment: <T = unknown>(id: string, version: number) =>
      transport.post<T>(
        `${PAYMENTS_PATH}/${encodeURIComponent(assertIdentifier(id))}/cancel`,
        {
          body: { version },
        }
      ),
    /** Sets when an issued invoice falls due. */
    createReceivable: <T = unknown>(body: {
      invoiceId: string
      dueAt: string
      version: number
    }) => transport.post<T>(RECEIVABLES_PATH, { body }),
  }
}
