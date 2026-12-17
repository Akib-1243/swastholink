import { useMutation } from "@tanstack/react-query"
import { createPaymentIntent } from "../api/billing-actions"

export function useCreatePaymentIntent() {
  return useMutation({ mutationFn: createPaymentIntent })
}
