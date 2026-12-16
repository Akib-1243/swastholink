import type { IntegrationType } from "../types/integration-type"

export const serviceTypes: readonly IntegrationType[] = [
  {
    id: "ehr",
    name: "EHR / EMR",
    category: "Clinical",
    description: "Electronic health record connectivity",
    detail:
      "Connect an external health record system to exchange authorized clinical information.",
  },
  {
    id: "lab",
    name: "Laboratory systems",
    category: "Clinical",
    description: "Lab orders and result exchange",
    detail: "Send laboratory orders and receive their results.",
  },
  {
    id: "imaging",
    name: "Imaging systems",
    category: "Clinical",
    description: "Imaging and diagnostic workflows",
    detail: "Connect imaging workflows and exchange diagnostic reports.",
  },
  {
    id: "calendar",
    name: "Calendar",
    category: "Operations",
    description: "Appointment calendar synchronization",
    detail: "Keep an external calendar in step with your appointments.",
  },
  {
    id: "storage",
    name: "Cloud storage",
    category: "Operations",
    description: "Secure document storage",
    detail: "Set up private document storage and file access permissions.",
  },
  {
    id: "messaging",
    name: "Messaging",
    category: "Communication",
    description: "Patient communication services",
    detail: "Use an approved messaging provider for patient communication.",
  },
  {
    id: "payments",
    name: "Payment gateway",
    category: "Payments",
    description: "Payment processing connectivity",
    detail:
      "Set up a payment provider and review its required security settings.",
  },
]
