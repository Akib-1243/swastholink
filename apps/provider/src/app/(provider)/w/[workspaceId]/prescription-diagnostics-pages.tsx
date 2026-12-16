"use client"
import { Records, Orders } from "@/features/workspace/records"

export function PrescriptionListPage() {
  return <Records kind="prescriptions" />
}

export function PrescriptionDetailPage() {
  return <Records kind="prescriptions" title="Prescription details" />
}

export function DiagnosticOrdersPage() {
  return <Orders />
}

export function DiagnosticOrderDetailPage() {
  return <Orders />
}

export function DiagnosticReportsPage() {
  return <Records kind="diagnostic-results" title="Diagnostic reports" />
}

export function DiagnosticResultsPage() {
  return <Records kind="diagnostic-results" />
}

export function DiagnosticResultDetailPage() {
  return <Records kind="diagnostic-results" title="Result details" />
}
