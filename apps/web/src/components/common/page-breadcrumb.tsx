"use client"

import {
  Breadcrumb,
  BreadcrumbItem,
  BreadcrumbLink,
  BreadcrumbList,
  BreadcrumbPage,
  BreadcrumbSeparator,
} from "@swastholink/ui/components/breadcrumb"
import Link from "next/link"
import { Fragment } from "react"
import { routes } from "@/config/routes"

export interface Crumb {
  readonly label: string
  readonly href?: string
}

/** Home > section > item. The last crumb is the current page and has no link. */
export function PageBreadcrumb({
  items,
}: {
  readonly items: readonly Crumb[]
}) {
  const trail: readonly Crumb[] = [
    { label: "Home", href: routes.home },
    ...items,
  ]
  return (
    <Breadcrumb>
      <BreadcrumbList>
        {trail.map((item, index) => {
          const last = index === trail.length - 1
          return (
            <Fragment key={`${item.label}-${index}`}>
              <BreadcrumbItem>
                {last || !item.href ? (
                  <BreadcrumbPage>{item.label}</BreadcrumbPage>
                ) : (
                  <BreadcrumbLink render={<Link href={item.href} />}>
                    {item.label}
                  </BreadcrumbLink>
                )}
              </BreadcrumbItem>
              {last ? null : <BreadcrumbSeparator />}
            </Fragment>
          )
        })}
      </BreadcrumbList>
    </Breadcrumb>
  )
}
