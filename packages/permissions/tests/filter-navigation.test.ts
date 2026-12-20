import { describe, expect, it } from "vitest"
import { filterNavigation, filterNavigationGroups } from "../src"

describe("navigation filter (gap G-23)", () => {
  const items = [
    { title: "Dashboard" },
    { title: "Members", capability: "membership.manage" },
    { title: "Settings", capability: "workspace.manage" },
  ]

  it("keeps entries without a capability and hides the ones the user lacks", () => {
    expect(
      filterNavigation(items, ["workspace.read"]).map((item) => item.title)
    ).toEqual(["Dashboard"])
    expect(filterNavigation(items, []).map((item) => item.title)).toEqual([
      "Dashboard",
    ])
  })

  it("shows a gated entry when its capability is granted", () => {
    expect(
      filterNavigation(items, ["membership.manage"]).map((item) => item.title)
    ).toEqual(["Dashboard", "Members"])
  })

  it("filters every named group and keeps the group names and order", () => {
    const groups = filterNavigationGroups(
      {
        main: items,
        other: [{ title: "Settings", capability: "workspace.manage" }],
      },
      ["workspace.manage"]
    )

    expect(Object.keys(groups)).toEqual(["main", "other"])
    expect((groups.main ?? []).map((item) => item.title)).toEqual([
      "Dashboard",
      "Settings",
    ])
    expect((groups.other ?? []).map((item) => item.title)).toEqual(["Settings"])
  })
})
