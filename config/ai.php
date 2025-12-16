<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AI / Model Configuration
    |--------------------------------------------------------------------------
    |
    | Central place to control which AI model the application should use.
    | Set `ENABLE_CLAUDE_HAIKU=true` in your `.env` to enable Claude Haiku 4.5
    | for all clients. You can also explicitly set `AI_DEFAULT_MODEL`.
    |
    */

    'enable_claude_haiku' => env('ENABLE_CLAUDE_HAIKU', false),

    // Default model selection. If ENABLE_CLAUDE_HAIKU is true and AI_DEFAULT_MODEL
    // is not set, the app will use `claude-haiku-4.5`.
    'default_model' => env('AI_DEFAULT_MODEL', env('ENABLE_CLAUDE_HAIKU', false) ? 'claude-haiku-4.5' : 'gpt-4o'),

    // Optional: provider-specific config (API keys, endpoints) can go here.
    'providers' => [
        'anthropic' => [
            'api_key' => env('ANTHROPIC_API_KEY'),
            'base_uri' => env('ANTHROPIC_API_BASE', 'https://api.anthropic.com'),
        ],
        'openai' => [
            'api_key' => env('OPENAI_API_KEY'),
            'base_uri' => env('OPENAI_API_BASE', 'https://api.openai.com'),
        ],
    ],
];
