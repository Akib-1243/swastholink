import { ApiError } from "@swastholink/api-client"
import { useMutation } from "@tanstack/react-query"

export type FieldErrors = Readonly<Record<string, readonly string[]>>

interface SubmitOptions<TResult> {
  /** Shown when the failure did not come from the API. */
  readonly fallback: string
  /** Replaces the API's own message. */
  readonly describe?: (error: ApiError) => string
  readonly onSuccess?: (result: TResult) => void
}

/** Pending, success and error state for a form. `submit` resolves to whether it succeeded. */
export function useSubmit<TInput = void, TResult = unknown>(
  send: (input: TInput) => Promise<TResult>,
  { fallback, describe, onSuccess }: SubmitOptions<TResult>
) {
  const { mutateAsync, isPending, isSuccess, error, reset } = useMutation({
    mutationFn: send,
    onSuccess,
  })
  const apiError = error instanceof ApiError ? error : null
  const fieldErrors: FieldErrors = apiError?.fieldErrors ?? {}

  return {
    pending: isPending,
    succeeded: isSuccess,
    error: apiError
      ? (describe?.(apiError) ?? apiError.message)
      : error
        ? fallback
        : null,
    fieldErrors,
    reset,
    submit: (input: TInput): Promise<boolean> =>
      mutateAsync(input).then(
        () => true,
        () => false
      ),
  }
}
