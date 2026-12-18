import { legalDocuments } from "../utils/legal-sections"
import { LegalDocument } from "./legal-document"

export function PrivacyNotice() {
  return <LegalDocument document={legalDocuments.privacy} />
}
