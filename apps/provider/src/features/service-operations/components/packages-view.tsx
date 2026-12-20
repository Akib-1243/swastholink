"use client"

import { ApiError } from "@swastholink/api-client"
import type { HealthcarePackage } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { Switch } from "@swastholink/ui/components/switch"
import { Textarea } from "@swastholink/ui/components/textarea"
import { useParams } from "next/navigation"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import {
  usePackageAction,
  usePackageCommands,
  usePackageItemSearch,
  usePackages,
} from "../hooks/use-packages"
import { packageFormSchema } from "../schemas/package-form"

type Item = { kind: "test" | "service"; id: string; name: string }

const STATUS_LABELS: Record<HealthcarePackage["publicationStatus"], string> = {
  draft: "Draft",
  published: "Published",
  archived: "Archived",
}

function problem(error: unknown) {
  if (error instanceof ApiError) {
    if (error.status === 409)
      return (
        error.message ||
        "Someone changed this package meanwhile. The list is refreshed; try again."
      )
    if (error.status === 403)
      return "Only package managers of this workspace can do that."
    if (error.status === 422)
      return error.message || "Check the package details."
  }
  return "That did not work. Try again in a moment."
}

const taka = (price: HealthcarePackage["price"]) =>
  price
    ? `${price.currency} ${Number(price.amount).toLocaleString("en-IN")}`
    : "No price"

/** The workspace's health packages: create, publish or unpublish, archive, and delete unused drafts. */
export function PackagesView() {
  const { workspaceId } = useParams<{ workspaceId: string }>()
  const list = usePackages(workspaceId)
  const action = usePackageAction(workspaceId)
  const commands = usePackageCommands(workspaceId)
  const [message, setMessage] = useState("")
  const [creating, setCreating] = useState(false)

  function run(done: string, task: () => Promise<unknown>) {
    setMessage("")
    action.mutate(task, {
      onSuccess: () => setMessage(done),
      onError: (error) => setMessage(problem(error)),
    })
  }

  return (
    <div className="space-y-6">
      <div className="flex flex-wrap items-center justify-between gap-3">
        <p className="text-sm text-muted-foreground">
          Published packages appear on the public site once your organization is
          approved.
        </p>
        <Button
          onClick={() => setCreating((open) => !open)}
          variant={creating ? "outline" : "default"}
        >
          {creating ? "Close form" : "New package"}
        </Button>
      </div>
      {creating ? (
        <NewPackageForm
          workspaceId={workspaceId}
          onCreated={() => setCreating(false)}
        />
      ) : null}
      {message ? (
        <p role="status" className="text-sm">
          {message}
        </p>
      ) : null}
      {list.isPending ? (
        <Skeleton className="h-40 w-full rounded-xl" />
      ) : list.isError ? (
        <p role="alert" className="text-sm text-destructive">
          The packages could not be loaded.{" "}
          <Button variant="link" onClick={() => void list.refetch()}>
            Retry
          </Button>
        </p>
      ) : list.data.length === 0 ? (
        <EmptyState
          icon="package"
          title="No packages yet"
          description="Bundle tests and services into a checkup patients can book in one go."
        />
      ) : (
        <ul className="space-y-3">
          {list.data.map((item) => (
            <li
              key={item.id}
              className="flex flex-col gap-3 rounded-xl border border-border bg-card p-4 sm:flex-row sm:items-center sm:justify-between"
            >
              <div className="min-w-0 space-y-1">
                <p className="flex flex-wrap items-center gap-2 font-medium">
                  {item.name}
                  <Badge
                    variant={
                      item.publicationStatus === "published"
                        ? "secondary"
                        : "outline"
                    }
                  >
                    {STATUS_LABELS[item.publicationStatus]}
                  </Badge>
                  {item.platformSuspended ? (
                    <Badge variant="destructive">
                      Hidden by SwasthoLink review
                    </Badge>
                  ) : null}
                </p>
                <p className="text-sm text-muted-foreground">
                  {taka(item.price)} · {item.items.length} item
                  {item.items.length === 1 ? "" : "s"}
                  {item.homeCollection ? " · home sample" : ""}
                </p>
              </div>
              <div className="flex flex-wrap gap-2">
                {item.publicationStatus === "draft" ? (
                  <Button
                    size="sm"
                    disabled={action.isPending}
                    onClick={() =>
                      run("Package published.", () =>
                        commands.setPublished(item, true)
                      )
                    }
                  >
                    Publish
                  </Button>
                ) : null}
                {item.publicationStatus === "published" ? (
                  <Button
                    size="sm"
                    variant="outline"
                    disabled={action.isPending}
                    onClick={() =>
                      run("Package moved back to draft.", () =>
                        commands.setPublished(item, false)
                      )
                    }
                  >
                    Unpublish
                  </Button>
                ) : null}
                {item.publicationStatus !== "archived" ? (
                  <Button
                    size="sm"
                    variant="outline"
                    disabled={action.isPending}
                    onClick={() => {
                      if (
                        window.confirm(
                          `Archive "${item.name}"? It leaves the public site for good; past orders keep it.`
                        )
                      ) {
                        run("Package archived.", () => commands.archive(item))
                      }
                    }}
                  >
                    Archive
                  </Button>
                ) : null}
                {item.publicationStatus === "draft" ? (
                  <Button
                    size="sm"
                    variant="ghost"
                    disabled={action.isPending}
                    onClick={() => {
                      if (
                        window.confirm(
                          `Delete the draft "${item.name}"? This cannot be undone.`
                        )
                      ) {
                        run("Draft deleted.", () => commands.remove(item))
                      }
                    }}
                  >
                    Delete draft
                  </Button>
                ) : null}
              </div>
            </li>
          ))}
        </ul>
      )}
    </div>
  )
}

function NewPackageForm({
  workspaceId,
  onCreated,
}: {
  readonly workspaceId: string
  readonly onCreated: () => void
}) {
  const action = usePackageAction(workspaceId)
  const commands = usePackageCommands(workspaceId)
  const [form, setForm] = useState({
    name: "",
    summary: "",
    price: "",
    compareAt: "",
    genderRule: "any",
    ageMinYears: "",
    ageMaxYears: "",
    validityDays: "",
    homeCollection: false,
  })
  const [items, setItems] = useState<Item[]>([])
  const [search, setSearch] = useState("")
  const found = usePackageItemSearch(search)
  const [error, setError] = useState("")
  const set = (name: keyof typeof form) => (value: string | boolean) =>
    setForm((current) => ({ ...current, [name]: value }))
  const digits =
    (name: keyof typeof form) => (event: { target: { value: string } }) =>
      set(name)(event.target.value.replace(/\D/g, ""))

  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const parsed = packageFormSchema.safeParse({ ...form, items })
    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? "Check the package details.")
      return
    }
    setError("")
    const data = parsed.data
    action.mutate(
      () =>
        commands.create({
          name: data.name,
          summary: data.summary,
          price:
            data.price === null
              ? null
              : { amount: data.price.toFixed(2), currency: "BDT" },
          compareAt:
            data.compareAt === null
              ? null
              : { amount: data.compareAt.toFixed(2), currency: "BDT" },
          genderRule: data.genderRule,
          ageMinYears: data.ageMinYears,
          ageMaxYears: data.ageMaxYears,
          validityDays: data.validityDays,
          homeCollection: data.homeCollection,
          items: data.items.map((item) =>
            item.kind === "test" ? { testId: item.id } : { serviceId: item.id }
          ),
        }),
      { onSuccess: onCreated, onError: (failure) => setError(problem(failure)) }
    )
  }

  return (
    <form onSubmit={submit}>
      <SectionCard title="New package (saved as a draft)">
        <div className="grid gap-4 sm:grid-cols-2">
          <FormField id="package-name" label="Name" className="sm:col-span-2">
            <Input
              id="package-name"
              value={form.name}
              maxLength={150}
              onChange={(event) => set("name")(event.target.value)}
              required
            />
          </FormField>
          <FormField
            id="package-summary"
            label="Short summary"
            className="sm:col-span-2"
          >
            <Textarea
              id="package-summary"
              rows={2}
              maxLength={300}
              value={form.summary}
              onChange={(event) => set("summary")(event.target.value)}
            />
          </FormField>
          <FormField id="package-price" label="Price (BDT)">
            <Input
              id="package-price"
              inputMode="numeric"
              value={form.price}
              onChange={digits("price")}
            />
          </FormField>
          <FormField
            id="package-compare"
            label="Usual price (BDT, optional)"
            hint="Shown struck through when higher than the price."
          >
            <Input
              id="package-compare"
              inputMode="numeric"
              value={form.compareAt}
              onChange={digits("compareAt")}
            />
          </FormField>
          <FormField id="package-gender" label="Suits">
            <NativeSelect
              id="package-gender"
              value={form.genderRule}
              onChange={(event) => set("genderRule")(event.target.value)}
            >
              <NativeSelectOption value="any">Anyone</NativeSelectOption>
              <NativeSelectOption value="female">Women</NativeSelectOption>
              <NativeSelectOption value="male">Men</NativeSelectOption>
            </NativeSelect>
          </FormField>
          <div className="grid grid-cols-2 gap-3">
            <FormField id="package-age-min" label="From age">
              <Input
                id="package-age-min"
                inputMode="numeric"
                value={form.ageMinYears}
                onChange={digits("ageMinYears")}
              />
            </FormField>
            <FormField id="package-age-max" label="To age">
              <Input
                id="package-age-max"
                inputMode="numeric"
                value={form.ageMaxYears}
                onChange={digits("ageMaxYears")}
              />
            </FormField>
          </div>
          <FormField
            id="package-validity"
            label="Valid for (days after booking)"
          >
            <Input
              id="package-validity"
              inputMode="numeric"
              value={form.validityDays}
              onChange={digits("validityDays")}
            />
          </FormField>
          <label className="flex items-center justify-between gap-3 rounded-lg bg-muted/40 p-3 text-sm">
            Sample taken at home
            <Switch
              checked={form.homeCollection}
              onCheckedChange={(checked) => set("homeCollection")(checked)}
            />
          </label>
        </div>
        <fieldset className="space-y-3">
          <legend className="text-sm font-medium">
            Tests and services included
          </legend>
          {items.length > 0 ? (
            <ul className="flex flex-wrap gap-2">
              {items.map((item) => (
                <li key={item.id}>
                  <Badge variant="secondary" className="gap-1">
                    {item.name}
                    <Button
                      type="button"
                      size="xs"
                      variant="ghost"
                      className="ml-1"
                      aria-label={`Remove ${item.name}`}
                      onClick={() =>
                        setItems((current) =>
                          current.filter((entry) => entry.id !== item.id)
                        )
                      }
                    >
                      ×
                    </Button>
                  </Badge>
                </li>
              ))}
            </ul>
          ) : null}
          <FormField
            id="package-item-search"
            label="Find a test or service"
            hint="Type at least two letters."
          >
            <Input
              id="package-item-search"
              value={search}
              onChange={(event) => setSearch(event.target.value)}
            />
          </FormField>
          {found.data && found.data.length > 0 ? (
            <ul className="flex flex-wrap gap-2">
              {found.data
                .filter(
                  (option) => !items.some((item) => item.id === option.id)
                )
                .map((option) => (
                  <li key={option.id}>
                    <Button
                      type="button"
                      size="sm"
                      variant="outline"
                      onClick={() =>
                        setItems((current) => [...current, option])
                      }
                    >
                      + {option.name}{" "}
                      <span className="text-muted-foreground">
                        ({option.kind})
                      </span>
                    </Button>
                  </li>
                ))}
            </ul>
          ) : search.trim().length >= 2 && found.isSuccess ? (
            <p className="text-sm text-muted-foreground">
              Nothing in the catalogue matches.
            </p>
          ) : null}
        </fieldset>
        <Button
          type="submit"
          loading={action.isPending}
          disabled={action.isPending}
          className="self-start"
        >
          Save draft
        </Button>
        {error ? (
          <p role="alert" className="text-sm text-destructive">
            {error}
          </p>
        ) : null}
      </SectionCard>
    </form>
  )
}
