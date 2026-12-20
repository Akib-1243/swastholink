"use client"

import { Spinner } from "@swastholink/ui/components/spinner"
import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import { icons } from "@swastholink/ui/icons"
import Image from "next/image"
import { type FormEvent } from "react"
import { usePatientPhoto } from "../hooks/use-patient-photo"

export function PatientPhoto({ id }: { readonly id: string }) {
  const { photo, save } = usePatientPhoto(id)
  const jpeg = photo.data?.jpegBase64
  const ProfileIcon = icons.user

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
        <CardDescription>
          The picture your care team sees next to your name.
        </CardDescription>
      </CardHeader>
      <CardContent className="space-y-4">
        <div className="flex flex-col items-center gap-4 rounded-2xl bg-muted/20 bg-muted/40 p-5 text-center sm:flex-row sm:text-left">
          {jpeg ? (
            <Image
              unoptimized
              src={`data:image/jpeg;base64,${jpeg}`}
              alt="Your profile photo"
              width={96}
              height={96}
              className="size-24 shrink-0 rounded-full border-4 border-background object-cover shadow-sm"
            />
          ) : (
            <div
              aria-hidden="true"
              className="flex size-24 shrink-0 items-center justify-center rounded-full border-4 border-background bg-primary/10 text-primary shadow-sm"
            >
              <ProfileIcon className="size-10" />
            </div>
          )}
          <p className="text-sm leading-relaxed text-muted-foreground">
            Clinicians can see this photo when they can read your records in
            their workspace.
          </p>
        </div>
        {photo.isPending && (
          <p
            role="status"
            className="flex items-center gap-2 text-sm text-muted-foreground"
          >
            <Spinner size="sm" label={null} />
            Loading your photo…
          </p>
        )}
        {photo.isError && (
          <p role="status">Your current photo could not be loaded.</p>
        )}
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
          <div className="flex flex-wrap gap-2 pt-1">
            <Button
              type="submit"
              disabled={save.isPending}
              className="min-h-11"
            >
              <icons.upload aria-hidden="true" />
              {jpeg ? "Replace photo" : "Upload photo"}
            </Button>
            {(jpeg || photo.isError) && (
              <Button
                type="button"
                variant="outline"
                disabled={save.isPending}
                className="min-h-11"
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
          <p
            role="alert"
            className="rounded-lg bg-destructive/10 px-3 py-2 text-sm text-destructive"
          >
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
