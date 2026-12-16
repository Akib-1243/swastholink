"use client"

import { Button } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { useState } from "react"
import { SectionCard } from "@/components/shared/section-card"
import type { IntegrationType } from "../types/integration-type"
import { findIntegrationTypes } from "../utils/find-integration-types"
import { IntegrationCard } from "./integration-card"
import { IntegrationDialog } from "./integration-dialog"

const all = "All categories"

/** The kinds of systems a workspace can connect to, with search and a filter. */
export function IntegrationDirectory({
  title,
  types,
}: {
  readonly title: string
  readonly types: readonly IntegrationType[]
}) {
  const [search, setSearch] = useState("")
  const [category, setCategory] = useState(all)
  const [selected, setSelected] = useState<IntegrationType | null>(null)
  const categories = [...new Set(types.map((type) => type.category))]
  const visible = findIntegrationTypes(
    types,
    search,
    category === all ? null : category
  )

  return (
    <SectionCard title={title}>
      <div className="flex flex-wrap items-center gap-3">
        <Input
          type="search"
          aria-label="Search"
          placeholder="Search"
          value={search}
          onChange={(event) => setSearch(event.target.value)}
          className="sm:max-w-sm sm:min-w-48 sm:flex-1"
        />
        <NativeSelect
          className="shrink-0 max-sm:w-full"
          aria-label="Category"
          value={category}
          onChange={(event) => setCategory(event.target.value)}
        >
          {[all, ...categories].map((option) => (
            <NativeSelectOption key={option}>{option}</NativeSelectOption>
          ))}
        </NativeSelect>
      </div>
      {visible.length === 0 ? (
        <EmptyState
          icon="search"
          title="Nothing found"
          description="Try another search or category."
          action={
            <Button
              variant="outline"
              onClick={() => {
                setSearch("")
                setCategory(all)
              }}
            >
              Clear filters
            </Button>
          }
        />
      ) : (
        <ul className="grid gap-4 sm:grid-cols-[repeat(auto-fill,minmax(15rem,1fr))]">
          {visible.map((type) => (
            <li key={type.id}>
              <IntegrationCard type={type} onSelect={setSelected} />
            </li>
          ))}
        </ul>
      )}
      <IntegrationDialog type={selected} onClose={() => setSelected(null)} />
    </SectionCard>
  )
}
