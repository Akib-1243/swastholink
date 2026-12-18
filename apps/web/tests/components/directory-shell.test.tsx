import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { DirectoryShell } from "@/features/public-directory/components/directory-shell"
import { FeaturedDirectoryList } from "@/features/public-directory/components/featured-directory-list"

vi.mock("next/link", () => ({
  default: ({ href, children, ...props }: { href: string; children: React.ReactNode }) => (
    <a href={href} {...props}>
      {children}
    </a>
  ),
}))

afterEach(cleanup)

type Row = { id: string; name: string }
const page = (data: Row[], total = data.length) => ({ data, meta: { page: 1, perPage: 12, total } })

async function shell(load: () => Promise<ReturnType<typeof page>>, searchParams = {}) {
  render(
    await DirectoryShell<Row>({
      searchParams,
      href: "/tests",
      label: "tests",
      load,
      itemKey: (row) => row.id,
      renderItem: (row) => <span>{row.name}</span>,
    })
  )
}

it("passes the parsed filters to the read and lists the rows", async () => {
  const load = vi.fn().mockResolvedValue(page([{ id: "1", name: "Blood count" }], 30))
  await shell(load, { q: "blood", page: "2", sort: "-name" })
  expect(load).toHaveBeenCalledWith(expect.objectContaining({ q: "blood", page: 2, sort: "-name" }))
  expect(screen.getByText("Blood count")).toBeTruthy()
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
  const props = { title: "Tests", description: "d", href: "/tests", linkLabel: "All", itemKey: (row: Row) => row.id, renderItem: (row: Row) => row.name }
  expect(await FeaturedDirectoryList<Row>({ ...props, load: () => Promise.reject(new Error("down")) })).toBeNull()
  expect(await FeaturedDirectoryList<Row>({ ...props, load: async () => [] })).toBeNull()
})
