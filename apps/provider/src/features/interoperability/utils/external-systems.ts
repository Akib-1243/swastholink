import type { IntegrationType } from "../types/integration-type"

const detail =
  "Review the system's compatibility, supported exchange standards and required credentials before you set up a connection."

export const externalSystems: readonly IntegrationType[] = [
  {
    id: "ehr",
    name: "Electronic health records",
    category: "Clinical",
    description: "External patient record platforms",
    detail,
  },
  {
    id: "lis",
    name: "Laboratory information systems",
    category: "Diagnostics",
    description: "Laboratory orders and results",
    detail,
  },
  {
    id: "img",
    name: "Imaging systems",
    category: "Diagnostics",
    description: "Diagnostic imaging and reports",
    detail,
  },
  {
    id: "rx",
    name: "Pharmacy systems",
    category: "Clinical",
    description: "Prescription and medication workflows",
    detail,
  },
  {
    id: "bil",
    name: "Billing platforms",
    category: "Operations",
    description: "Billing and financial workflows",
    detail,
  },
  {
    id: "com",
    name: "Communication services",
    category: "Operations",
    description: "Messaging and notification services",
    detail,
  },
]
