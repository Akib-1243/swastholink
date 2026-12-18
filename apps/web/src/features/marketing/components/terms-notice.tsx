import { legalDocuments } from "../utils/legal-sections"
import { LegalDocument } from "./legal-document"

export function TermsNotice() {
  return <LegalDocument document={legalDocuments.terms} />
}
