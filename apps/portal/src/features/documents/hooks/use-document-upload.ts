import { useMutation } from "@tanstack/react-query"
import { uploadDocument } from "../api/upload-document"

export function useDocumentUpload() {
  return useMutation({
    mutationFn: ({
      file,
      title,
      key,
    }: {
      file: File
      title: string
      key: string
    }) => uploadDocument(file, title, key),
  })
}
