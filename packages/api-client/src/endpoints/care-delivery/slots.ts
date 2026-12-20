import {
  assertIdentifier,
  type BookSlotRequest,
  type SlotBooking,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

// Patient-side booking. The server resolves the patient from the session, so no
// patient identifier is ever sent from here.
const SLOTS_PATH = "/api/v1/slots"
const MY_APPOINTMENTS_PATH = "/api/v1/my/appointments"
const DISCOVERY_SLOTS_PATH = "/api/v1/discovery/slots"
const PLANS_PATH = "/api/v1/schedule-plans"

export function createCareSlotsEndpoints(transport: Transport) {
  return {
    /** The open times of one professional on one day. Public: no sign-in needed. */
    listForProfessional<T = unknown>(
      professionalId: string,
      params: {
        readonly date?: string
        readonly visitMode?: "in_person" | "video" | "home"
        readonly page?: number
        readonly perPage?: number
      } = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      const page = params.page ?? 1
      const perPage = params.perPage ?? 20
      if (
        !Number.isSafeInteger(page) ||
        page < 1 ||
        !Number.isSafeInteger(perPage) ||
        perPage < 1 ||
        perPage > 50
      ) {
        throw new Error("Invalid pagination")
      }
      return transport.get<T>(DISCOVERY_SLOTS_PATH, {
        ...options,
        query: {
          ...params,
          professionalId: assertIdentifier(professionalId),
          page,
          perPage,
        },
      })
    },

    /** Takes one place in a slot for the signed-in patient. Answers the appointment and its actual status. */
    book<TResponse = SlotBooking, TInput = BookSlotRequest>(
      slotId: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${SLOTS_PATH}/${encodeURIComponent(assertIdentifier(slotId))}/book`,
        { ...options, body: payload }
      )
    },

    /** The signed-in patient's own appointments. */
    mine<T = unknown>(
      params: {
        readonly status?: string
        /** upcoming: not yet started and still open; past: started or closed. */
        readonly when?: "upcoming" | "past"
        readonly page?: number
        readonly perPage?: number
      } = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      const page = params.page ?? 1
      const perPage = params.perPage ?? 20
      if (
        !Number.isSafeInteger(page) ||
        page < 1 ||
        !Number.isSafeInteger(perPage) ||
        perPage < 1 ||
        perPage > 50
      ) {
        throw new Error("Invalid pagination")
      }
      return transport.get<T>(MY_APPOINTMENTS_PATH, {
        ...options,
        query: { ...params, page, perPage },
      })
    },

    /** Cancels the signed-in patient's own appointment and frees the place. */
    cancelMine<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      appointmentId: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${MY_APPOINTMENTS_PATH}/${encodeURIComponent(
          assertIdentifier(appointmentId)
        )}/cancel`,
        { ...options, body: payload }
      )
    },

    /** One of the signed-in patient's own appointments. */
    getMine<T = unknown>(
      appointmentId: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      return transport.get<T>(
        `${MY_APPOINTMENTS_PATH}/${encodeURIComponent(assertIdentifier(appointmentId))}`,
        options
      )
    },

    /** Changes the reason or visit type of the patient's own open appointment. */
    updateMine<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      appointmentId: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.patch<TResponse>(
        `${MY_APPOINTMENTS_PATH}/${encodeURIComponent(assertIdentifier(appointmentId))}`,
        { ...options, body: payload }
      )
    },

    /** Moves the patient's own appointment to another open time of the same professional. */
    rescheduleMine<
      TResponse = unknown,
      TInput = Readonly<Record<string, unknown>>,
    >(
      appointmentId: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${MY_APPOINTMENTS_PATH}/${encodeURIComponent(
          assertIdentifier(appointmentId)
        )}/reschedule`,
        { ...options, body: payload }
      )
    },

    // ---- The provider side: the weekly plan behind the slots ----

    /** The provider's own plans, each with its rules and exceptions. */
    listPlans<T = unknown>(
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      return transport.get<T>(PLANS_PATH, options)
    },

    /** Creates a plan the provider can hang rules on. */
    createPlan<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(PLANS_PATH, {
        ...options,
        body: payload,
      })
    },

    /** Adds one weekly rule to a plan. */
    addRule<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      planId: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${PLANS_PATH}/${encodeURIComponent(assertIdentifier(planId))}/rules`,
        { ...options, body: payload }
      )
    },

    /** Adds a day off or extra hours to a plan. */
    addException<
      TResponse = unknown,
      TInput = Readonly<Record<string, unknown>>,
    >(
      planId: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${PLANS_PATH}/${encodeURIComponent(assertIdentifier(planId))}/exceptions`,
        { ...options, body: payload }
      )
    },

    /** Materialises the plan's slots over a date range. Safe to call repeatedly. */
    generateSlots<
      TResponse = unknown,
      TInput = Readonly<Record<string, unknown>>,
    >(
      planId: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${PLANS_PATH}/${encodeURIComponent(assertIdentifier(planId))}/generate`,
        { ...options, body: payload }
      )
    },
  }
}
