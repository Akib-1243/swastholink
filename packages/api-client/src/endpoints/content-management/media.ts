import { assertIdentifier } from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

const ASSETS_PATH = "/api/v1/media-assets"
const PUBLIC_PATH = "/api/v1/media"

export function createMediaEndpoints(transport: Transport) {
  return {
    /** The acting workspace's own assets, newest first. */
    list<T = unknown>(
      params: { readonly page?: number; readonly perPage?: number } = {},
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
      return transport.get<T>(ASSETS_PATH, {
        ...options,
        query: { page, perPage },
      })
    },

    /** Turns an already-uploaded, already-scanned image into a media asset. */
    create<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(ASSETS_PATH, {
        ...options,
        body: payload,
      })
    },

    /** Publishes an asset so the public directory may show it. */
    publish<TResponse = unknown>(
      assetId: string,
      options: TransportRequestOptions<TResponse> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${ASSETS_PATH}/${encodeURIComponent(assertIdentifier(assetId))}/publish`,
        options
      )
    },

    /** Withdraws a picture from the public directory. */
    archive<TResponse = unknown>(
      assetId: string,
      options: TransportRequestOptions<TResponse> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${ASSETS_PATH}/${encodeURIComponent(assertIdentifier(assetId))}/archive`,
        options
      )
    },

    /**
     * Shows an asset as the signed-in professional's photo, or as the logo or
     * cover of the organization behind the acting workspace. The asset's
     * purpose must match the target.
     */
    attach<TResponse = unknown>(
      assetId: string,
      payload: {
        readonly workspaceId: string
        readonly target:
          "professional_photo" | "organization_logo" | "organization_cover"
      },
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${ASSETS_PATH}/${encodeURIComponent(assertIdentifier(assetId))}/attach`,
        {
          ...options,
          body: {
            workspaceId: assertIdentifier(payload.workspaceId),
            target: payload.target,
          },
        }
      )
    },

    /**
     * The public URL of a published picture.
     *
     * The version is part of the query so a picture that changes gets a new URL
     * rather than a stale cached copy. Use it as an `<img src>`; it needs no
     * session. The server marks it no-store like every other response.
     */
    publicUrl(assetId: string, version: number): string {
      if (!Number.isSafeInteger(version) || version < 1) {
        throw new Error("Invalid media version")
      }
      return `${PUBLIC_PATH}/${encodeURIComponent(
        assertIdentifier(assetId)
      )}?v=${version}`
    },
  }
}
