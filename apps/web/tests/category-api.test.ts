import { beforeEach, expect, it, vi } from "vitest"
import { getProfessionals } from "@/features/professionals/api/get-professionals"
import { getOrganizations } from "@/features/organizations/api/get-organizations"

const api = vi.hoisted(() => ({
  client: vi.fn(),
  professionals: vi.fn(),
  organizations: vi.fn(),
}))

vi.mock("server-only", () => ({}))
vi.mock("next/headers", () => ({
  headers: async () =>
    new Headers({
      cookie: "swastholink-session=synthetic-cookie",
      "x-request-id": "req-1",
    }),
}))
vi.mock("@swastholink/api-client/server", () => ({
  createServerClient: (...args: unknown[]) => {
    api.client(...args)
    return {
      healthcareAccess: {
        discovery: {
          professionals: api.professionals,
          organizations: api.organizations,
        },
      },
    }
  },
}))

beforeEach(() => {
  vi.clearAllMocks()
  api.professionals.mockResolvedValue({
    data: [],
    meta: { page: 1, perPage: 12, total: 0 },
  })
  api.organizations.mockResolvedValue({
    data: [],
    meta: { page: 1, perPage: 12, total: 0 },
  })
})

it("sends profession, specialty, sort and page to the public professionals list", async () => {
  await getProfessionals({
    q: "a",
    sort: "-name",
    page: 2,
    perPage: 12,
    profession: "nurse",
    specialty: "cardiology",
  })
  expect(api.professionals).toHaveBeenCalledWith({
    q: "a",
    sort: "-name",
    page: 2,
    perPage: 12,
    profession: "nurse",
    specialty: "cardiology",
  })
})

it("sends organization type and district, and never forwards the visitor's session cookie", async () => {
  await getOrganizations({ organizationType: "clinic", district: "Dhaka" })
  expect(api.organizations).toHaveBeenCalledWith({
    organizationType: "clinic",
    district: "Dhaka",
  })
  const [, options] = api.client.mock.calls[0] as [
    string,
    { defaultHeaders: Record<string, string> },
  ]
  expect(JSON.stringify(options.defaultHeaders)).not.toContain(
    "synthetic-cookie"
  )
})
