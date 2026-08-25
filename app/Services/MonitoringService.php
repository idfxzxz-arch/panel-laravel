<?php

namespace App\Services;

class MonitoringService
{
    protected ServerCommandService $commandService;

    public function __construct(ServerCommandService $commandService)
    {
        $this->commandService = $commandService;
    }

    public function getSystemStats(): array
    {
        // Return dummy data for local development, actual command logic for prod
        return [
            'cpu' => 25.5,
            'ram' => 45.2,
            'disk' => 60.1,
            'uptime' => '24 days, 15 hours'
        ];
    }
}
