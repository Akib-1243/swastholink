"use client"

import { SecurityBoard } from "./security-board"
import type { SecurityBoardConfig } from "../types/security-records"

const CONFIG: SecurityBoardConfig = {
  resource: "auth/login-history",
  title: "Login activity",
  singular: "login event",
}

/** Login Activity: a register read from the admin API. */
export function SecurityLoginActivityView() {
  return <SecurityBoard config={CONFIG} />
}
