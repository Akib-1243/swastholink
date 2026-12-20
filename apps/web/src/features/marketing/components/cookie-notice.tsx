import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@swastholink/ui/components/table"
import { cookiePurposes, legalDocuments } from "../utils/legal-sections"
import { LegalDocument } from "./legal-document"

export function CookieNotice() {
  return (
    <LegalDocument document={legalDocuments.cookies}>
      <section aria-labelledby="cookie-table" className="space-y-3">
        <h2 id="cookie-table" className="text-xl font-medium text-foreground">
          What we store today
        </h2>
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Name</TableHead>
              <TableHead>Purpose</TableHead>
              <TableHead>Kind</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {cookiePurposes.map((cookie) => (
              <TableRow key={cookie.name}>
                <TableCell className="font-medium">{cookie.name}</TableCell>
                <TableCell className="whitespace-normal">
                  {cookie.purpose}
                </TableCell>
                <TableCell>{cookie.kind}</TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </section>
    </LegalDocument>
  )
}
