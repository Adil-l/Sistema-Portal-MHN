<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) — Biobanco MHN
    |--------------------------------------------------------------------------
    |
    | Permite que o frontend (localhost:3000 / 5500 / etc.) comunique com a API
    | Laravel em localhost:8000 sem ser bloqueado pelo browser.
    |
    | Em produção, substitua os localhost pelos domínios reais do seu servidor.
    |
    */

    /*
    | Rotas da API onde o CORS é aplicado.
    | 'api/*' cobre todos os endpoints: /api/login, /api/samples, etc.
    */
    'paths' => [
        'api/*',
        'sanctum/csrf-cookie',
    ],

    /*
    | Métodos HTTP permitidos.
    | '*' permite GET, POST, PUT, PATCH, DELETE, OPTIONS.
    */
    'allowed_methods' => ['*'],

    /*
    | Origens (domínios + porta) que podem chamar a API.
    | Adicione aqui TODOS os endereços onde o frontend é servido.
    */
    'allowed_origins' => ['*'],

    /*
    | Padrões regex para origens dinâmicas (ex: subdomínios variáveis).
    | Deixar vazio na maioria dos casos.
    */
    'allowed_origins_patterns' => [],

    /*
    | Headers HTTP que o cliente pode enviar.
    | '*' permite Content-Type, Authorization, Accept, etc.
    */
    'allowed_headers' => ['*'],

    /*
    | Headers que o browser pode ler na resposta (além dos padrão).
    | Útil para expor headers customizados ao frontend.
    */
    'exposed_headers' => [],

    /*
    | Tempo (em segundos) que o browser guarda em cache o resultado
    | do preflight OPTIONS. 0 = sem cache.
    */
    'max_age' => 0,

    /*
    | Permite envio de cookies / credenciais cross-origin.
    | Manter false a menos que use sessões com Sanctum SPA.
    */
    'supports_credentials' => false,

];