import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it } from "vitest"
import { SearchForm } from "@/features/search/components/search-form"

afterEach(cleanup)

it("removes the category dropdown while preserving the selected category on submit", () => {
  const { container } = render(<SearchForm q="heart" category="professionals" />)

  expect(screen.queryByRole("combobox")).toBeNull()
  expect(screen.queryByText("All categories")).toBeNull()
  expect(container.querySelector('input[type="hidden"][name="category"]')?.getAttribute("value")).toBe("professionals")
})
