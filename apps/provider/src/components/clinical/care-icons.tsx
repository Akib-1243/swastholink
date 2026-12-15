
import type { SVGProps, ReactNode } from "react"

export type CareIconName =
  | "pill"
  | "prescription"
  | "bottle"
  | "flask"
  | "microscope"
  | "report"
  | "tube"
  | "scan"
  | "search"
  | "plus"
  | "arrow"
  | "clock"
  | "calendar"
  | "download"
  | "check"
  | "alert"
  | "file"
  | "user"
  | "activity"
  | "filter"
  | "more"
  | "chevron"
  | "printer"
  | "shield"
  | "close"

const shapes: Record<CareIconName, ReactNode> = {
  pill: <><path d="m4.9 19.1 14.2-14.2a5 5 0 0 0-7.1-7.1L-2.2 19.1a5 5 0 0 0 7.1 0Z" transform="translate(3 3) scale(.75)"/><path d="m8 16 8-8"/></>,
  prescription: <><path d="M7 3h10a2 2 0 0 1 2 2v16H5V5a2 2 0 0 1 2-2Z"/><path d="M9 3V2h6v1m-6 7h6m-6 4h6m-6 4h3"/></>,
  bottle: <><path d="M9 3h6v4l2 2v11a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V9l2-2V3Z"/><path d="M9 7h6m-8 6h10"/></>,
  flask: <><path d="M9 3h6m-5 0v7l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3"/><path d="M8 16h8"/></>,
  microscope: <><path d="m9 3 5 5m-7-3 4-4 6 6-4 4"/><path d="m13 10-4 4m-3-1 5 5m-8 3h18M9 18a6 6 0 0 1 6-6"/></>,
  report: <><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8m-8 4h5"/></>,
  tube: <><path d="M8 3h8m-7 0v15a3 3 0 0 0 6 0V3"/><path d="M9 14h6m-6-4h6"/></>,
  scan: <><path d="M4 8V5a1 1 0 0 1 1-1h3m8 0h3a1 1 0 0 1 1 1v3m0 8v3a1 1 0 0 1-1 1h-3m-8 0H5a1 1 0 0 1-1-1v-3"/><circle cx="12" cy="12" r="4"/></>,
  search: <><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></>,
  plus: <path d="M12 5v14m-7-7h14"/>,
  arrow: <><path d="M5 12h14m-6-6 6 6-6 6"/></>,
  clock: <><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></>,
  calendar: <><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4m8-4v4M3 9h18"/></>,
  download: <><path d="M12 3v12m-5-5 5 5 5-5"/><path d="M4 17v4h16v-4"/></>,
  check: <path d="m5 12 4 4L19 6"/>,
  alert: <><path d="m12 3 9 18H3L12 3Z"/><path d="M12 9v4m0 3h.01"/></>,
  file: <><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/></>,
  user: <><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></>,
  activity: <path d="M3 12h4l3-8 4 16 3-8h4"/>,
  filter: <path d="M4 6h16M7 12h10m-7 6h4"/>,
  more: <><circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/></>,
  chevron: <path d="m9 18 6-6-6-6"/>,
  printer: <><path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6z"/></>,
  shield: <><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></>,
  close: <path d="m6 6 12 12M18 6 6 18"/>,
}

export function CareIcon({
  name,
  size = 20,
  ...props
}: SVGProps<SVGSVGElement> & {
  name: CareIconName
  size?: number
}) {
  return (
    <svg
      width={size}
      height={size}
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth="1.7"
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
      {...props}
    >
      {shapes[name]}
    </svg>
  )
}
