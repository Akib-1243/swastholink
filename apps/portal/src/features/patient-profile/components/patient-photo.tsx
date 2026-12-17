"use client"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import Image from "next/image"
import { type FormEvent } from "react"
import { usePatientPhoto } from "../hooks/use-patient-photo"

export function PatientPhoto({ id }: { readonly id: string }) {
  const { photo, save } = usePatientPhoto(id)
  const jpeg = photo.data?.jpegBase64

  function upload(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const form = event.currentTarget
    const file = new FormData(form).get("photo")
    if (file instanceof File && file.size > 0) {
      save.mutate(file, { onSuccess: () => form.reset() })
    }
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle>Profile photo</CardTitle>
      </CardHeader>
      <CardContent className="space-y-4">
        {jpeg && (
          <Image
            unoptimized
            src={`data:image/jpeg;base64,${jpeg}`}
            alt="Your profile photo"
            width={96}
            height={96}
            className="size-24 rounded-full object-cover"
          />
        )}
        {photo.isPending && <p role="status">Loading profile photo...</p>}
        {photo.isError && (
          <p role="status">Your current photo could not be loaded.</p>
        )}
        <p className="text-sm text-muted-foreground">
          Clinicians can see this photo when they can read your records in their
          workspace.
        </p>
        <form onSubmit={upload} className="space-y-2">
          <Label htmlFor="patient-photo">Choose a JPEG or PNG up to 2 MB</Label>
          <Input
            id="patient-photo"
            name="photo"
            type="file"
            accept="image/jpeg,image/png"
            required
            disabled={save.isPending}
          />
          <div className="flex flex-wrap gap-2">
            <Button type="submit" disabled={save.isPending}>
              {jpeg ? "Replace photo" : "Upload photo"}
            </Button>
            {(jpeg || photo.isError) && (
              <Button
                type="button"
                variant="outline"
                disabled={save.isPending}
                onClick={() => save.mutate(null)}
              >
                Remove photo
              </Button>
            )}
          </div>
        </form>
        {save.isPending && <p role="status">Saving photo...</p>}
        {save.isSuccess && (
          <p role="status">{jpeg ? "Photo saved." : "Photo removed."}</p>
        )}
        {save.isError && (
          <p role="alert">
            {save.error instanceof ApiError && save.error.status === 422
              ? (save.error.fieldErrors?.photo?.[0] ??
                "Check the image format and size.")
              : "The photo change could not be confirmed. Please try again."}
          </p>
        )}
      </CardContent>
    </Card>
  )
}
