from fastapi import APIRouter

from app.api.v1.router import router as v1
from app.core.health.router import probe_router

router = APIRouter()
router.include_router(v1, prefix="/v1")
router.include_router(probe_router)
