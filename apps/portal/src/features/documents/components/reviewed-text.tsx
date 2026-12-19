import { useState } from "react"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"

export function ReviewedText({ text }: { text: string }) {
  const [query, setQuery] = useState("")
  const [index, setIndex] = useState(0)
  const needle = query.normalize().trim().toLowerCase()
  const lines = text.split(/\r\n?|\n/)
  const matches = needle
    ? lines.flatMap((line, position) =>
        line.normalize().toLowerCase().includes(needle) ? [position] : []
      )
    : []
  const current = matches[index]

  return (
    <div className="min-w-0 space-y-3">
      <p
        role="status"
        className="rounded-xl border border-success/30 bg-success/10 px-3 py-2 text-sm font-medium text-success"
      >
        Text reviewed and approved.
      </p>
      <Label htmlFor="reviewed-search">Find in approved text</Label>
      <Input
        id="reviewed-search"
        type="search"
        autoComplete="off"
        spellCheck={false}
        maxLength={120}
        value={query}
        onChange={(event) => {
          setQuery(event.target.value)
          setIndex(0)
        }}
      />
      {needle && (
        <div className="space-y-2">
          <p role="status" className="text-sm text-muted-foreground">
            {current === undefined
              ? "No matching lines."
              : "Match " +
                (index + 1) +
                " of " +
                matches.length +
                " on line " +
                (current + 1)}
          </p>
          {matches.length > 1 && (
            <div className="flex flex-wrap gap-2">
              <Button
                variant="outline"
                disabled={index === 0}
                className="min-h-11"
                onClick={() => setIndex(index - 1)}
              >
                Previous match
              </Button>
              <Button
                variant="outline"
                disabled={index + 1 === matches.length}
                className="min-h-11"
                onClick={() => setIndex(index + 1)}
              >
                Next match
              </Button>
            </div>
          )}
        </div>
      )}
      <div
        className="max-h-72 overflow-auto rounded-xl border border-border bg-muted/30 p-4 break-words whitespace-pre-wrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
        tabIndex={0}
        role="region"
        aria-label="Approved text"
      >
        {current === undefined ? (
          text
        ) : (
          <>
            {lines.slice(0, current).join("\n")}
            {current > 0 && "\n"}
            <mark
              ref={(node) =>
                node?.scrollIntoView?.({
                  block: "nearest",
                  container: "nearest",
                } as ScrollIntoViewOptions)
              }
            >
              {lines[current]}
            </mark>
            {current < lines.length - 1 && "\n"}
            {lines.slice(current + 1).join("\n")}
          </>
        )}
      </div>
    </div>
  )
}
