<?php

namespace App\Services;

class WpmApiService
{
    private WarehouseApiService $warehouseService;

    public function __construct(?WarehouseApiService $warehouseService = null)
    {
        $this->warehouseService = $warehouseService ?? app(WarehouseApiService::class);
    }

    public function getMasterBarang(?string $query = null): array
    {
        return $this->warehouseService->getMasterBarang($query);
    }

    public function getVehicleBySpb(string $noSpb): array
    {
        return $this->warehouseService->getVehicleBySpb($noSpb);
    }

    public function getVehiclesBySpbList(?string $area = null): array
    {
        return $this->warehouseService->getVehiclesBySpbList($area);
    }
}