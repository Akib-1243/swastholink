import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { DirectoryShell } from "@/features/public-directory/components/directory-shell"
import { FeaturedDirectoryList } from "@/features/public-directory/components/featured-directory-list"

vi.mock("next/link", () => ({
  default: ({
    href,
    children,
    ...props
  }: {
    href: string
    children: React.ReactNode
  }) => (
    <a href={href} {...props}>
      {children}
    </a>
  ),
}))

afterEach(cleanup)

type Row = { id: string; name: string }
const page = (data: Row[], total = data.length) => ({
  data,
  meta: { page: 1, perPage: 12, total },
})

const specialty = {
  kind: "select",
  name: "specialty",
  label: "Specialty",
  anyLabel: "All specialties",
  options: [{ value: "cardiology", label: "Cardiology" }],
} as const

async function shell(
  load: () => Promise<ReturnType<typeof page>>,
  searchParams = {},
  fields: readonly (typeof specialty)[] = []
) {
  render(
    await DirectoryShell<Row>({
      searchParams,
      href: "/tests",
      label: "tests",
      fields,
      load,
      itemKey: (row) => row.id,
      renderItem: (row, view) => <span>{`${row.name} (${view})`}</span>,
    })
  )
}

it("passes the parsed filters to the read and lists the rows", async () => {
  const load = vi
    .fn()
    .mockResolvedValue(page([{ id: "1", name: "Blood count" }], 30))
  await shell(load, { q: "blood", page: "2", sort: "-name" })
  expect(load).toHaveBeenCalledWith(
    expect.objectContaining({ q: "blood", page: 2, sort: "-name" })
  )
  expect(screen.getByText("Blood count (grid)")).toBeTruthy()
  expect(screen.getByText(/30 results/)).toBeTruthy()
  expect(screen.getByText("Page 2 of 3")).toBeTruthy()
})

it("shows a clear empty state for a search with no matches", async () => {
  await shell(async () => page([]), { q: "zzz" })
  expect(screen.getByText("No matches")).toBeTruthy()
  expect(screen.getByText("Clear filters")).toBeTruthy()
})

it("shows an error with a retry link when the API fails", async () => {
  await shell(async () => Promise.reject(new Error("down")))
  expect(screen.getByRole("alert").textContent).toContain("could not be loaded")
  expect(screen.getByText("Try again").getAttribute("href")).toBe("/tests")
})

it("hides a featured row when the read fails or is empty", async () => {
  const props = {
    title: "Tests",
    description: "d",
    href: "/tests",
    linkLabel: "All",
    itemKey: (row: Row) => row.id,
    renderItem: (row: Row) => row.name,
  }
  expect(
    await FeaturedDirectoryList<Row>({
      ...props,
      load: () => Promise.reject(new Error("down")),
    })
  ).toBeNull()
  expect(
    await FeaturedDirectoryList<Row>({ ...props, load: async () => [] })
  ).toBeNull()
})

it("keeps a sort the list does not offer out of the read", async () => {
  const load = vi.fn().mockResolvedValue(page([]))
  await shell(load, { sort: "soonest" })
  expect(load).toHaveBeenCalledWith(expect.objectContaining({ sort: "name" }))
})

it("draws list rows and links to the grid view with the same filters", async () => {
  await shell(
    async () => page([{ id: "1", name: "ECG" }]),
    { view: "list", specialty: "cardiology" },
    [specialty]
  )
  expect(screen.getByText("ECG (list)")).toBeTruthy()
  expect(screen.getByText("Grid view").closest("a")?.getAttribute("href")).toBe(
    "/tests?specialty=cardiology"
  )
})

it("shows each filter in use as a removable chip, and clear all", async () => {
  await shell(
    async () => page([{ id: "1", name: "ECG" }]),
    { q: "heart", specialty: "cardiology" },
    [specialty]
  )
  const chips = screen.getByRole("group", { name: "Filters in use" })
  expect(chips.textContent).toContain("Specialty: Cardiology")
  const remove = Array.from(chips.querySelectorAll("a")).map((link) =>
    link.getAttribute("href")
  )
  expect(remove).toEqual([
    "/tests?specialty=cardiology",
    "/tests?q=heart",
    "/tests",
  ])
})
