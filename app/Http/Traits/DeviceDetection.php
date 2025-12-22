<?php

namespace App\Http\Traits;

use Jenssegers\Agent\Agent;

trait DeviceDetection
{
    /**
     * Cached agent instance
     */
    protected ?Agent $agent = null;

    /**
     * Get the Agent instance
     */
    protected function getAgent(): Agent
    {
        if (!$this->agent) {
            $this->agent = new Agent();
        }

        return $this->agent;
    }

    /**
     * Check if the current device is mobile or tablet
     */
    protected function isMobileDevice(): bool
    {
        $agent = $this->getAgent();
        
        return $agent->isMobile() || $agent->isTablet();
    }

    /**
     * Get device-specific view path using subdirectories
     * 
     * @param string $basePath Base view path (e.g., 'admin.users')
     * @param string $viewName View name (e.g., 'index')
     * @return string View path with device subdirectory (e.g., 'admin.users-desktop.index')
     */
    protected function viewPath(string $basePath, string $viewName = 'index'): string
    {
        $suffix = $this->isMobileDevice() ? 'mobile' : 'desktop';
        
        return "{$basePath}-{$suffix}.{$viewName}";
    }
}
