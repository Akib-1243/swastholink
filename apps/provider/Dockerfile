FROM node:24-alpine AS base
ENV PNPM_HOME="/pnpm"
ENV PATH="$PNPM_HOME:$PATH"
RUN corepack enable && corepack prepare pnpm@10.12.1 --activate

FROM base AS builder
WORKDIR /app
COPY pnpm-lock.yaml pnpm-workspace.yaml package.json turbo.json ./
COPY packages ./packages
COPY apps/provider ./apps/provider
COPY apps/web/tests/unit/config-test-helpers.ts ./apps/web/tests/unit/
RUN pnpm install --frozen-lockfile

ARG NEXT_PUBLIC_BASE_PATH=""
ARG NEXT_PUBLIC_API_URL=http://localhost:8000
ARG NEXT_PUBLIC_WEB_URL=http://localhost:3000
ARG NEXT_PUBLIC_ACCOUNT_URL=http://localhost:3001
ARG NEXT_PUBLIC_PORTAL_URL=http://localhost:3002
ARG NEXT_PUBLIC_PROVIDER_URL=http://localhost:3003
ARG NEXT_PUBLIC_ADMIN_URL=http://localhost:3004
ARG NEXT_PUBLIC_APP_URL=http://localhost:3003
ENV NEXT_PUBLIC_BASE_PATH=$NEXT_PUBLIC_BASE_PATH
ENV NEXT_PUBLIC_API_URL=$NEXT_PUBLIC_API_URL \
    NEXT_PUBLIC_WEB_URL=$NEXT_PUBLIC_WEB_URL \
    NEXT_PUBLIC_ACCOUNT_URL=$NEXT_PUBLIC_ACCOUNT_URL \
    NEXT_PUBLIC_PORTAL_URL=$NEXT_PUBLIC_PORTAL_URL \
    NEXT_PUBLIC_PROVIDER_URL=$NEXT_PUBLIC_PROVIDER_URL \
    NEXT_PUBLIC_ADMIN_URL=$NEXT_PUBLIC_ADMIN_URL \
    NEXT_PUBLIC_APP_URL=$NEXT_PUBLIC_APP_URL

RUN pnpm --filter @swastholink/provider build

FROM node:24-alpine AS runner
WORKDIR /app
ARG NEXT_PUBLIC_BASE_PATH=""
ENV NEXT_PUBLIC_BASE_PATH=$NEXT_PUBLIC_BASE_PATH
ENV NODE_ENV=production
ENV PORT=3003
ENV HOSTNAME=0.0.0.0
RUN addgroup --system --gid 1001 nodejs && adduser --system --uid 1001 nextjs

COPY --from=builder --chown=nextjs:nodejs /app/apps/provider/.next/standalone ./
COPY --from=builder --chown=nextjs:nodejs /app/apps/provider/.next/static ./apps/provider/.next/static
COPY --from=builder --chown=nextjs:nodejs /app/apps/provider/public ./apps/provider/public

USER nextjs
EXPOSE 3003
HEALTHCHECK --interval=15s --timeout=3s --retries=5 --start-period=20s \
  CMD node -e "fetch('http://127.0.0.1:' + process.env.PORT + process.env.NEXT_PUBLIC_BASE_PATH + '/robots.txt', {headers: {'X-Gateway-Secret': process.env.GATEWAY_SHARED_SECRET || ''}, redirect: 'error'}).then(r => process.exit(r.ok ? 0 : 1)).catch(() => process.exit(1))"
CMD ["node", "apps/provider/server.js"]
