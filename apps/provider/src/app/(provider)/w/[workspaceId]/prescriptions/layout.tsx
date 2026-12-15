import type { ReactNode } from "react"

export default function PrescriptionsLayout({
  children,
}: {
  children: ReactNode
}) {
  return (
    <div className="min-h-full px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto w-full max-w-[1500px]">{children}</div>
    </div>
  )
}
