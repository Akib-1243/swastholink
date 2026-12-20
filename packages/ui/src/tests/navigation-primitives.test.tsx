import { describe, expect, it, vi } from "vitest"
import { render, screen } from "@testing-library/react"
import { renderToStaticMarkup } from "react-dom/server"
import type { CSSProperties } from "react"
import userEvent from "@testing-library/user-event"
import { AppSearch } from "../components/app-bar"
import { PageHeader } from "../components/page-header"
import {
  RouteBackProvider,
  RouteBreadcrumb,
} from "../components/route-breadcrumb"
import { RouteTabs } from "../components/route-tabs"
import { NavList } from "../components/nav-list"
import { Sidebar, SidebarProvider } from "../components/sidebar"

describe("Multi-page navigation primitives", () => {
  it("positions the desktop sidebar below its app bar", () => {
    const markup = renderToStaticMarkup(
      <SidebarProvider style={{ "--sidebar-top": "4rem" } as CSSProperties}>
        <Sidebar>
          <div>Navigation</div>
        </Sidebar>
      </SidebarProvider>
    )

    expect(markup).toContain("top-[var(--sidebar-top,0px)]")
    expect(markup).toContain("bottom-0")
  })

  it("renders NavList in grid and list variants", () => {
    render(
      <>
        <NavList
          label="Grid hub"
          links={[
            {
              label: "Organizations",
              href: "/organizations",
              description: "Manage clinics.",
              icon: "building",
            },
          ]}
        />
        <NavList
          label="Security list"
          variant="list"
          links={[
            {
              label: "Password",
              href: "/security/password",
              description: "Change your password.",
              meta: "Updated",
              icon: "lock",
            },
          ]}
        />
      </>
    )

    expect(screen.getByRole("link", { name: /Organizations/i })).toBeTruthy()
    expect(screen.getByText("Manage clinics.")).toBeTruthy()
    expect(screen.getByRole("link", { name: /Password/i })).toBeTruthy()
    expect(screen.getByText("Updated")).toBeTruthy()
  })

  it("marks the matching RouteTabs tab with aria-current page", () => {
    render(
      <RouteTabs
        label="Organizations"
        pathname="/organizations/pending"
        tabs={[
          { label: "Overview", href: "/organizations", match: "exact" },
          { label: "Pending", href: "/organizations/pending" },
        ]}
      />
    )

    expect(
      screen
        .getByRole("link", { name: "Overview" })
        .getAttribute("aria-current")
    ).toBeNull()
    expect(
      screen.getByRole("link", { name: "Pending" }).getAttribute("aria-current")
    ).toBe("page")
  })

  it("matches AppSearch items by keywords and stores recent selections", async () => {
    globalThis.ResizeObserver = class ResizeObserver {
      observe() {}
      unobserve() {}
      disconnect() {}
    }
    Element.prototype.scrollIntoView = vi.fn()
    window.localStorage.clear()
    const user = userEvent.setup()
    const onNavigate = vi.fn()

    render(
      <AppSearch
        storageKey="test-recent"
        onNavigate={onNavigate}
        groups={[
          {
            label: "Security",
            items: [
              {
                title: "MFA",
                href: "/security/mfa",
                keywords: ["2fa", "authenticator"],
              },
            ],
          },
        ]}
      />
    )

    await user.click(screen.getByRole("button", { name: "Search" }))
    await user.type(screen.getByPlaceholderText("Search"), "2fa")
    await user.click(screen.getByText("MFA"))

    expect(onNavigate).toHaveBeenCalledWith("/security/mfa")
    expect(window.localStorage.getItem("test-recent")).toContain(
      "/security/mfa"
    )
  })

  it("renders RouteBreadcrumb back link on nested routes and hides on root routes", () => {
    const { container, rerender } = render(
      <RouteBreadcrumb
        pathname="/security"
        labels={{ "/security": "Security", "/security/mfa": "MFA" }}
      />
    )
    expect(container.firstChild).toBeNull()

    rerender(
      <RouteBreadcrumb
        pathname="/w/ws-1/patients/550e8400-e29b-41d4-a716-446655440000"
        basePath="/w/ws-1"
        labels={{ "/w/ws-1/patients": "Patients" }}
      />
    )
    expect(
      screen
        .getByRole("link", { name: "Back to Patients" })
        .getAttribute("href")
    ).toBe("/w/ws-1/patients")
  })

  it("renders inline PageHeader back button via RouteBackProvider and explicit backHref", () => {
    const { rerender } = render(
      <RouteBackProvider
        pathname="/security"
        labels={{ "/security": "Security", "/security/password": "Password" }}
      >
        <PageHeader title="Security" />
      </RouteBackProvider>
    )

    expect(screen.queryByRole("link", { name: /Back to/i })).toBeNull()

    rerender(
      <RouteBackProvider
        pathname="/security/password"
        labels={{ "/security": "Security", "/security/password": "Password" }}
      >
        <PageHeader title="Password" />
      </RouteBackProvider>
    )

    expect(
      screen
        .getByRole("link", { name: "Back to Security" })
        .getAttribute("href")
    ).toBe("/security")

    rerender(
      <PageHeader
        title="Password"
        backHref="/security"
        backLabel="Back to Security"
      />
    )

    expect(
      screen
        .getByRole("link", { name: "Back to Security" })
        .getAttribute("href")
    ).toBe("/security")
  })
})
