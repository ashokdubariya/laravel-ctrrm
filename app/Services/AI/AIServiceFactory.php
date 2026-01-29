<?php

namespace App\Services\AI;

use App\Models\Tenant;
use App\Services\AI\Providers\NullAIService;
use App\Services\AI\Providers\OpenAIService;

/**
 * AIServiceFactory
 * 
 * Factory for creating AI service instances based on tenant configuration.
 * Returns NullAIService if AI is disabled.
 */
class AIServiceFactory
{
    /**
     * Create AI service instance for tenant.
     */
    public static function make(?Tenant $tenant = null): AIServiceInterface
    {
        // If no tenant or AI disabled globally, return null service
        if (!$tenant || !config('ai.enabled', false)) {
            return new NullAIService();
        }

        // Check if tenant has AI enabled
        $aiEnabled = $tenant->getSetting('ai_enabled', false);
        
        if (!$aiEnabled) {
            return new NullAIService();
        }

        // Get configured provider
        $provider = $tenant->getSetting('ai_provider', config('ai.default_provider', 'null'));

        return match($provider) {
            'openai' => self::createOpenAIService($tenant),
            'anthropic' => self::createAnthropicService($tenant),
            default => new NullAIService(),
        };
    }

    /**
     * Create OpenAI service instance.
     */
    protected static function createOpenAIService(Tenant $tenant): AIServiceInterface
    {
        $apiKey = $tenant->getSetting('openai_api_key');
        $model = $tenant->getSetting('openai_model', config('ai.providers.openai.model', 'gpt-4'));

        if (empty($apiKey)) {
            return new NullAIService();
        }

        return new OpenAIService($apiKey, $model);
    }

    /**
     * Create Anthropic service instance (placeholder).
     */
    protected static function createAnthropicService(Tenant $tenant): AIServiceInterface
    {
        // Similar implementation for Anthropic/Claude
        // For now, return null service
        return new NullAIService();
    }

    /**
     * Check if AI is available for tenant.
     */
    public static function isAvailable(?Tenant $tenant = null): bool
    {
        $service = self::make($tenant);
        return $service->isAvailable();
    }
}
