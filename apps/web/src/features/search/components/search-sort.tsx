"use client"

import type { DiscoveryCategory } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { routes } from "@/config/routes"
import Form from "next/form"
import type { FormEvent } from "react"
import { SEARCH_SORTS } from "../utils/search-categories"

/**
 * Sort order of the results. A plain GET form that sends itself when the
 * choice changes, keeping the search text and category; without JavaScript
 * the button applies it.
 */
export function SearchSort({
  q,
  category,
  sort,
}: {
  readonly q?: string
  readonly category?: DiscoveryCategory
  readonly sort: string
}) {
  function submitOnChoice(event: FormEvent<HTMLFormElement>) {
    if (event.target instanceof HTMLSelectElement) {
      event.currentTarget.requestSubmit()
    }
  }

  return (
    <Form
      action={routes.discovery.search}
      scroll={false}
      aria-label="Sort results"
      onChange={submitOnChoice}
      className="flex items-center gap-2"
    >
      {q ? <Input type="hidden" name="q" value={q} /> : null}
      {category ? (
        <Input type="hidden" name="category" value={category} />
      ) : null}
      <label htmlFor="search-sort" className="text-sm text-muted-foreground">
        Sort
      </label>
      <NativeSelect
        id="search-sort"
        name="sort"
        defaultValue={sort}
        size="sm"
        className="w-auto rounded-full bg-muted/60 shadow-sm shadow-foreground/5"
      >
        {SEARCH_SORTS.map((option) => (
          <NativeSelectOption key={option.value} value={option.value}>
            {option.label}
          </NativeSelectOption>
        ))}
      </NativeSelect>
      <noscript>
        <Button
          type="submit"
          size="sm"
          variant="outline"
          className="rounded-full"
        >
          Sort
        </Button>
      </noscript>
    </Form>
  )
}
