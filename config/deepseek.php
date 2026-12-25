<?php

return [

    /*
    |--------------------------------------------------------------------------
    | DeepSeek Chat Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the TechWizi AI chat assistant ("techwizi"). The
    | assistant answers customer queries using only business data stored in
    | the `knowledge_base_entries` table, processed through the Laravel AI
    | SDK's DeepSeek provider (`config/ai.php` holds the API key).
    |
    | The guard-rail system prompt lives in App\Agents\TechwiziAgent.
    |
    */

    'agent_name' => env('DEEPSEEK_AGENT_NAME', 'techwizi'),

    'model' => env('DEEPSEEK_MODEL', 'deepseek-chat'),

    'timeout' => (int) env('DEEPSEEK_TIMEOUT', 30),

    /*
    | Maximum number of knowledge-base entries to pass as context. Keeping this
    | bounded controls prompt size, cost and latency.
    */
    'max_context_entries' => (int) env('DEEPSEEK_MAX_CONTEXT_ENTRIES', 20),
];
