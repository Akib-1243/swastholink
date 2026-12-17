import {
  assertIdentifier,
  clampPageSize,
  approvedTaskSchema,
  approvedTasksSchema,
  documentUploadReceiptSchema,
  documentListSchema,
  documentExtractionSchema,
  type DocumentExtraction,
  documentSchema,
  type DocumentFilters,
  type CursorPaginationParams,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

const BASE_PATH = "/api/v1/shared-services/documents"

export function createSharedDocumentsEndpoints(transport: Transport) {
  return {
    listApprovedTasks(page: number) {
      return transport.get("/api/v1/intelligence/assisted-tasks", {
        query: { page },
        validate: (payload) => approvedTasksSchema.parse(payload),
      })
    },
    approvedTask(id: string) {
      return transport.get(
        "/api/v1/intelligence/assisted-tasks/" +
          encodeURIComponent(assertIdentifier(id)),
        { validate: (payload) => approvedTaskSchema.parse(payload) }
      )
    },
    startExtraction(documentId: string) {
      return transport.post("/api/v1/intelligence/assisted-tasks", {
        body: { task_type: "document_extraction", document_id: documentId },
        timeoutMs: 28_000,
        validate: (payload) => documentExtractionSchema.parse(payload),
      })
    },
    latestExtraction(documentId: string) {
      return transport.get("/api/v1/intelligence/ai-review", {
        query: { document_id: documentId },
        validate: (payload: unknown): DocumentExtraction | null => {
          if (
            typeof payload !== "object" ||
            payload === null ||
            !("result" in payload)
          ) {
            throw new Error("Invalid extraction response.")
          }
          return payload.result === null
            ? null
            : documentExtractionSchema.parse(payload.result)
        },
      })
    },
    getExtraction(id: string) {
      return transport.get(
        "/api/v1/intelligence/ai-review/" +
          encodeURIComponent(assertIdentifier(id)),
        {
          validate: (payload) => documentExtractionSchema.parse(payload),
        }
      )
    },
    reviewExtraction(input: {
      output_id: string
      version: number
      decision: "approved" | "rejected"
      corrected_text?: string
    }) {
      return transport.post("/api/v1/intelligence/ai-review", {
        body: input,
        validate: (payload) => documentExtractionSchema.parse(payload),
      })
    },
    listOwned(filters: DocumentFilters) {
      return transport.get("/api/v1/documents", {
        query: { ...filters },
        validate: (payload) => documentListSchema.parse(payload),
      })
    },
    getOwned(id: string) {
      return transport.get(
        "/api/v1/documents/" + encodeURIComponent(assertIdentifier(id)),
        {
          validate: (payload) => documentSchema.parse(payload),
        }
      )
    },
    archive(id: string, version: number) {
      return transport.post(
        "/api/v1/documents/" +
          encodeURIComponent(assertIdentifier(id)) +
          "/archive",
        {
          body: { version },
          validate: (payload) => documentSchema.parse(payload),
        }
      )
    },
    upload(file: File, title: string, idempotencyKey: string) {
      const body = new FormData()
      body.set("file", file)
      body.set("title", title)

      return transport.post("/api/v1/documents", {
        body,
        idempotencyKey,
        timeoutMs: 60_000,
        validate: (payload) => documentUploadReceiptSchema.parse(payload),
      })
    },
    list<T = unknown>(
      params: CursorPaginationParams = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(BASE_PATH, {
        ...options,
        query: {
          cursor: params.cursor,
          limit: clampPageSize(params.limit),
        },
      })
    },
    getById<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(
        `${BASE_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },
    create<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(BASE_PATH, {
        ...options,
        body: payload,
      })
    },
    update<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      const safeId = assertIdentifier(id)
      return transport.patch<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(safeId)}`,
        {
          ...options,
          body: payload,
        }
      )
    },
    remove<TResponse = void>(
      id: string,
      options: TransportRequestOptions<TResponse> = {}
    ): Promise<TResponse> {
      const safeId = assertIdentifier(id)
      return transport.delete<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },
  }
}
