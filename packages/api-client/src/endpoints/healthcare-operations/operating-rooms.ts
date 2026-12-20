import type { OperationBooking, OperatingRoom } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/operating-room-management"
const ROOM_PATH = `${BASE_PATH}/rooms`

/**
 * The rooms operations are performed in, and the bookings made for them.
 *
 * A room is opened, described and changed until it is closed. A booking is
 * requested, confirmed, begun, and then finished or does not go ahead.
 */
export function createOperatingRoomEndpoints(transport: Transport) {
  const step = (
    id: string,
    name: "confirm" | "start" | "complete" | "cancel",
    version: number
  ) =>
    transport.post<OperationBooking>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    /** The rooms and the bookings made for them. */
    ...createResourceReader<
      OperatingRoom,
      { facilityId?: string; status?: string }
    >(transport, BASE_PATH),

    /** A room is opened for operations. */
    createRoom(body: {
      facilityId: string
      code: string
      name: string
    }): Promise<OperatingRoom> {
      return transport.post<OperatingRoom>(ROOM_PATH, { body })
    },

    /** The room is described or changed. */
    updateRoom(
      roomId: string,
      version: number,
      changes: { code?: string; name?: string; status?: string }
    ): Promise<OperatingRoom> {
      return transport.patch<OperatingRoom>(
        `${ROOM_PATH}/${encodeURIComponent(roomId)}`,
        {
          body: { version, ...changes },
        }
      )
    },

    /** The room and the team are ready. */
    confirm: (id: string, version: number) => step(id, "confirm", version),
    /** The operation begins. */
    start: (id: string, version: number) => step(id, "start", version),
    /** The operation is over. */
    complete: (id: string, version: number) => step(id, "complete", version),
    /** The operation does not go ahead. */
    cancel: (id: string, version: number) => step(id, "cancel", version),
    /** Books a room for an operation; the server checks who may and where. */
    createBooking: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
