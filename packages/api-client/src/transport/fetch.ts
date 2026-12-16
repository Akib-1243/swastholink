import { parseApplicationOrigin, type ApiClientConfig } from "../config"
import { ApiError } from "../errors/api-error"
import { buildRequestHeaders } from "./headers"
import { parseTransportResponse, type ResponseValidator } from "./response"

export type HttpMethod = "GET" | "POST" | "PUT" | "PATCH" | "DELETE"

export type QueryValue = string | number | boolean | null | undefined

export interface TransportRequestOptions<T = unknown> {
  readonly query?: Readonly<Record<string, QueryValue>>
  readonly body?: unknown
  readonly headers?: Readonly<Record<string, string>>
  readonly idempotencyKey?: string
  readonly signal?: AbortSignal
  readonly timeoutMs?: number
  readonly validate?: ResponseValidator<T>
}

export interface Transport {
  request<T = unknown>(
    method: HttpMethod,
    path: string,
    options?: TransportRequestOptions<T>
  ): Promise<T>
  get<T = unknown>(
    path: string,
    options?: TransportRequestOptions<T>
  ): Promise<T>
  post<T = unknown>(
    path: string,
    options?: TransportRequestOptions<T>
  ): Promise<T>
  put<T = unknown>(
    path: string,
    options?: TransportRequestOptions<T>
  ): Promise<T>
  patch<T = unknown>(
    path: string,
    options?: TransportRequestOptions<T>
  ): Promise<T>
  delete<T = unknown>(
    path: string,
    options?: TransportRequestOptions<T>
  ): Promise<T>
}

function hasControlOrSpace(value: string): boolean {
  for (let i = 0; i < value.length; i++) {
    const code = value.charCodeAt(i)
    if (code <= 0x20 || code === 0x7f) {
      return true
    }
  }
  return false
}

function buildSafeUrl(
  origin: string,
  path: string,
  query?: Readonly<Record<string, QueryValue>>
): string {
  if (
    !path.startsWith("/api/") ||
    path.startsWith("//") ||
    path.includes("\\") ||
    path.includes("..") ||
    hasControlOrSpace(path)
  ) {
    throw new Error("Invalid API path")
  }

  const url = new URL(path, origin)
  if (url.origin !== origin || !url.pathname.startsWith("/api/")) {
    throw new Error("Invalid API path")
  }

  if (query) {
    for (const [key, value] of Object.entries(query)) {
      if (value !== undefined && value !== null && String(value).length > 0) {
        url.searchParams.set(key, String(value))
      }
    }
  }

  return url.toString()
}

export function createTransport(config: ApiClientConfig): Transport {
  const origin = parseApplicationOrigin(config.baseUrl, config.requireHttps)
  const fetcher = config.fetcher ?? fetch
  const allowMutations = config.allowMutations ?? true

  async function request<T = unknown>(
    method: HttpMethod,
    path: string,
    options: TransportRequestOptions<T> = {}
  ): Promise<T> {
    if (method !== "GET" && !allowMutations) {
      throw new Error(`HTTP ${method} mutations are disabled on this client`)
    }

    const url = buildSafeUrl(origin, path, options.query)
    const form =
      method !== "GET" && options.body instanceof FormData
        ? options.body
        : undefined
    const hasJsonBody = method !== "GET" && options.body !== undefined && !form
    const headers = buildRequestHeaders({
      defaultHeaders: config.defaultHeaders,
      headers: options.headers,
      hasJsonBody,
      requestId: config.getRequestId?.(),
      idempotencyKey: options.idempotencyKey,
    })

    const timeoutSignal = AbortSignal.timeout(
      options.timeoutMs ??
        config.timeoutMs ??
        (path.startsWith("/api/v1/intelligence/") ? 30000 : 15000)
    )
    const signal = options.signal
      ? AbortSignal.any([options.signal, timeoutSignal])
      : timeoutSignal

    let response: Response
    try {
      response = await fetcher(url, {
        method,
        headers,
        body: form ?? (hasJsonBody ? JSON.stringify(options.body) : undefined),
        credentials: config.credentials ?? "omit",
        redirect: "error",
        cache: "no-store",
        signal,
      })
    } catch (cause) {
      const isTimeout =
        cause instanceof DOMException &&
        (cause.name === "TimeoutError" || cause.name === "AbortError")
      throw new ApiError({
        status: 0,
        code: isTimeout ? "TIMEOUT_ERROR" : "NETWORK_ERROR",
        message: isTimeout
          ? "API request timed out"
          : "API network request failed",
        cause,
      })
    }

    return parseTransportResponse<T>(response, options.validate)
  }

  return {
    request,
    get: (path, options) => request("GET", path, options),
    post: (path, options) => request("POST", path, options),
    put: (path, options) => request("PUT", path, options),
    patch: (path, options) => request("PATCH", path, options),
    delete: (path, options) => request("DELETE", path, options),
  }
}
