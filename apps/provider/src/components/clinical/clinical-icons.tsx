
import type { ReactNode, SVGProps } from "react"

export type ClinicalIconName =
  | "allergy"
  | "diagnosis"
  | "encounter"
  | "note"
  | "vitals"
  | "search"
  | "plus"
  | "chevron"
  | "calendar"
  | "clock"
  | "user"
  | "activity"
  | "heart"
  | "thermometer"
  | "pressure"
  | "download"
  | "filter"
  | "more"
  | "check"
  | "alert"
  | "file"
  | "arrow"
  | "close"
  | "shield"
  | "edit"
  | "save"
  | "mic"
  | "clipboard"

const paths: Record<ClinicalIconName, ReactNode> = {
  allergy: <><path d="M12 3 3.8 17.2a2 2 0 0 0 1.7 3h13a2 2 0 0 0 1.7-3L12 3Z"/><path d="M12 9v4m0 3h.01"/></>,
  diagnosis: <><path d="M9 3h6l1 3h3v15H5V6h3l1-3Z"/><path d="M9 12h6m-6 4h6m-6-8h3"/></>,
  encounter: <><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4m8-4v4M3 9h18m-13 5h3m-3 3h7"/></>,
  note: <><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8m-8 4h8"/></>,
  vitals: <><path d="M3 12h4l3-8 4 16 3-8h4"/></>,
  search: <><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></>,
  plus: <><path d="M12 5v14m-7-7h14"/></>,
  chevron: <path d="m9 18 6-6-6-6"/>,
  calendar: <><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4m8-4v4M3 9h18"/></>,
  clock: <><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></>,
  user: <><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></>,
  activity: <><path d="M3 12h4l3-8 4 16 3-8h4"/></>,
  heart: <path d="M20.8 8.8c0 5.5-8.8 11-8.8 11s-8.8-5.5-8.8-11A4.8 4.8 0 0 1 12 6.2a4.8 4.8 0 0 1 8.8 2.6Z"/>,
  thermometer: <><path d="M14 14.8V5a3 3 0 0 0-6 0v9.8a5 5 0 1 0 6 0Z"/><path d="M11 11v7"/></>,
  pressure: <><circle cx="12" cy="12" r="9"/><path d="m12 12 4-4m-4 4-2 4"/></>,
  download: <><path d="M12 3v12m-5-5 5 5 5-5"/><path d="M4 17v4h16v-4"/></>,
  filter: <><path d="M4 6h16M7 12h10m-7 6h4"/></>,
  more: <><circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/></>,
  check: <path d="m5 12 4 4L19 6"/>,
  alert: <><path d="m12 3 9 16H3L12 3Z"/><path d="M12 9v4m0 3h.01"/></>,
  file: <><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/></>,
  arrow: <><path d="M5 12h14m-6-6 6 6-6 6"/></>,
  close: <path d="m6 6 12 12M18 6 6 18"/>,
  shield: <><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></>,
  edit: <><path d="m15 5 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15l-0 5Z"/></>,
  save: <><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></>,
  mic: <><rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10a7 7 0 0 0 14 0m-7 7v5m-4 0h8"/></>,
  clipboard: <><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1m-6 6h6m-6 4h6"/></>,
}

export function ClinicalIcon({
  name,
  size = 20,
  className = "",
  ...props
}: SVGProps<SVGSVGElement> & {
  name: ClinicalIconName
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
      className={className}
      aria-hidden="true"
      {...props}
    >
      {paths[name]}
    </svg>
  )
}
