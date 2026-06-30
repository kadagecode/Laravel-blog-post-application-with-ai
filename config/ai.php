<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AI / OpenAI Configuration
    |--------------------------------------------------------------------------
    |
    | Store OpenAI-related configuration here. The API key should be provided
    | via the `OPENAI_API_KEY` environment variable. The `model` value can
    | be overridden with `OPENAI_MODEL` in the environment.
    |
    */

    'openai_key' => env('OPENAI_API_KEY'),
    'model' => env('OPENAI_MODEL', 'gpt-3.5-turbo'),
];
