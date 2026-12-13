"use client"

import { Button } from "@swastholink/ui/components/button"
import {
  Sheet,
  SheetContent,
  SheetDescription,
  SheetHeader,
  SheetTitle,
} from "@swastholink/ui/components/sheet"
import Link from "next/link"
import { useState } from "react"
import { icons } from "@swastholink/ui/icons"
import { navigation } from "@/components/navigation/navigation"

export function PublicSidebar() {
  const [open, setOpen] = useState(false)
  const MenuIcon = icons.menu

  return (
    <Sheet open={open} onOpenChange={setOpen}>
      <Button
        variant="ghost"
        size="icon"
        className="md:hidden"
        aria-label="Open navigation"
        aria-expanded={open}
        onClick={() => setOpen(true)}
      >
        <MenuIcon aria-hidden="true" />
      </Button>
      <SheetContent side="left">
        <SheetHeader>
          <SheetTitle>Explore SwasthoLink</SheetTitle>
          <SheetDescription>
            Find healthcare organizations and services.
          </SheetDescription>
        </SheetHeader>
        <nav aria-label="Primary" className="grid gap-1 px-4">
          {navigation.public.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              className="rounded-md px-3 py-2 text-sm text-foreground hover:bg-muted"
              onClick={() => setOpen(false)}
            >
              {item.title}
            </Link>
          ))}
        </nav>
      </SheetContent>
    </Sheet>
  )
}
