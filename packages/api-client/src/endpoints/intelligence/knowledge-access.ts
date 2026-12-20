import type { KnowledgeSource } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { resourcePath } from "../resource"

const BASE_PATH = "/api/v1/intelligence/knowledge-access"

/**
 * The documents the assistant may rely on.
 *
 * A source is drafted, approved once the assistant may rely on it, and retired
 * when it may no longer be relied on. A retired source is kept, because what
 * was said on the strength of it is part of the record.
 */
export function createIntelligenceKnowledgeAccessEndpoints(
  transport: Transport
) {
  const step = (id: string, name: "approve" | "retire", version: number) =>
    transport.post<KnowledgeSource>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    /** The assistant may now rely on this source. */
    approve: (id: string, version: number) => step(id, "approve", version),
    /** The assistant may no longer rely on this source. */
    retire: (id: string, version: number) => step(id, "retire", version),
  }
}
