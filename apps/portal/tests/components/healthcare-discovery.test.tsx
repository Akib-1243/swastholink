import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import {
  OrganizationDirectory,
  ProfessionalDirectory,
} from "@/features/healthcare"

const api = vi.hoisted(() => ({
  professionals: vi.fn(),
  organizations: vi.fn(),
  specialties: vi.fn(),
  services: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    healthcareAccess: {
      discovery: {
        professionals: api.professionals,
        organizations: api.organizations,
        specialties: api.specialties,
        services: api.services,
      },
    },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function page(data: unknown[]) {
  return { data, meta: { page: 1, perPage: 20, total: data.length } }
}

function professional(overrides: Record<string, unknown> = {}) {
  return {
    id: "professional-1",
    name: "Dr Asha Roy",
    professionCode: "physician",
    slug: "asha-roy",
    specialties: [{ slug: "cardiology", name: "Cardiology" }],
    ...overrides,
  }
}

function organization(overrides: Record<string, unknown> = {}) {
  return {
    id: "organization-1",
    name: "City Clinic",
    organizationType: "clinic",
    slug: "city-clinic",
    facilities: [
      {
        name: "City Clinic Dhanmondi",
        city: "Dhaka",
        district: "Dhaka",
        address: "Road 5",
      },
    ],
    ...overrides,
  }
}

beforeEach(() => {
  api.professionals.mockResolvedValue(page([]))
  api.organizations.mockResolvedValue(page([]))
  api.specialties.mockResolvedValue(page([]))
  api.services.mockResolvedValue(page([]))
})

it("lists professionals with their profession and specialty", async () => {
  api.professionals.mockResolvedValue(page([professional()]))

  render(await ProfessionalDirectory({ page: 1 }))

  expect(screen.getByText("Dr Asha Roy")).toBeTruthy()
  expect(screen.getByText(/Doctor · Cardiology/)).toBeTruthy()
})

it("sends the search term and page to the directory API", async () => {
  render(await ProfessionalDirectory({ q: "asha", page: 2 }))

  expect(api.professionals).toHaveBeenCalledWith({
    q: "asha",
    page: 2,
    perPage: 20,
  })
})

it("says when no professional matches the search", async () => {
  render(await ProfessionalDirectory({ q: "nobody", page: 1 }))

  expect(screen.getByText("No professionals found")).toBeTruthy()
})

it("reports a failed directory load", async () => {
  api.professionals.mockRejectedValue(new Error("unavailable"))
  api.organizations.mockRejectedValue(new Error("unavailable"))
  api.specialties.mockRejectedValue(new Error("unavailable"))
  api.services.mockRejectedValue(new Error("unavailable"))

  render(await ProfessionalDirectory({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
})

it("lists organizations with their facilities", async () => {
  api.organizations.mockResolvedValue(page([organization()]))

  render(await OrganizationDirectory({}))

  expect(screen.getByText("City Clinic")).toBeTruthy()
  expect(screen.getByText("Dhaka")).toBeTruthy()
})

it("says when there are no organizations", async () => {
  render(await OrganizationDirectory({}))

  expect(screen.getByText("No organizations found")).toBeTruthy()
})
