/** An emergency response request, as GET /api/v1/medical-response/response-requests/{id} returns it. */
export interface ResponseRequest {
  readonly id: string
  readonly requestNumber: string | null
  readonly status: string
  readonly callbackPhone: string | null
  readonly locationText: string | null
  readonly situationText: string | null
  readonly requestedAt: string | null
  readonly cancelledAt: string | null
  readonly createdAt: string | null
}
