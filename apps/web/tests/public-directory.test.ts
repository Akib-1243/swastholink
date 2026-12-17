import { expect, it, vi } from "vitest"
import {
  getDirectoryEntry,
  listDirectory,
} from "@/features/public-directory/api/directory"

const api = vi.hoisted(() => ({
  client: vi.fn(),
  list: vi.fn(),
  detail: vi.fn(),
}))

vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  serverRequestOptions: async () => ({
    apiUrl: "http://localhost:8000",
    cookieHeader: "swastholink-session=synthetic-cookie",
  }),
}))
vi.mock("@swastholink/api-client/server", () => ({
  createServerClient: (...args: unknown[]) => {
    api.client(...args)
    return {
      healthcareAccess: {
        discovery: { specialties: api.list, specialty: api.detail },
      },
    }
  },
}))

it("preserves search and pagination while calling public discovery without a session cookie", async () => {
  api.list.mockResolvedValue({
    data: [{ id: "example", name: "Example Specialty", slug: "example" }],
    meta: { page: 2, perPage: 20, total: 21 },
  })
  const result = await listDirectory("specialties", {
    page: 2,
    perPage: 20,
    q: "example",
  })

  expect(api.client).toHaveBeenLastCalledWith("http://localhost:8000", {
    defaultHeaders: {},
  })
  expect(api.list).toHaveBeenLastCalledWith({
    page: 2,
    perPage: 20,
    q: "example",
  })
  expect(result).toEqual({
    data: [
      {
        id: "example",
        name: "Example Specialty",
        href: "/specialties/example",
      },
    ],
    meta: { page: 2, perPage: 20, total: 21 },
  })
})

it("loads the selected public listing by slug", async () => {
  api.detail.mockResolvedValue({
    id: "example",
    name: "Example Specialty",
    slug: "example",
  })
  const result = await getDirectoryEntry("specialties", "example")

  expect(api.detail).toHaveBeenLastCalledWith("example")
  expect(result?.name).toBe("Example Specialty")
})
