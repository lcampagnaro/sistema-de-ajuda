<?php
/**
 * Nexo Help — configuração local da demo de portfólio.
 * Autônomo: sem banco, sem SSO e sem APIs externas.
 */

const NEXO_NAME = 'Nexo';
const NEXO_TAGLINE = 'Central de ajuda multi-produto';

/**
 * Contas de demonstração. Senha em texto só para a demo pública do portfólio.
 * Em produção real, use password_hash + banco.
 */
function nexoDemoUsers(): array
{
    static $users = null;
    if ($users !== null) {
        return $users;
    }

    $hash = password_hash('demo', PASSWORD_DEFAULT);
    $users = [
        'admin' => [
            'pass'  => $hash,
            'nome'  => 'Ana Admin',
            'email' => 'ana@nexo.demo',
            'perfil'=> 'admin',
        ],
        'operador' => [
            'pass'  => $hash,
            'nome'  => 'Carlos Operador',
            'email' => 'carlos@nexo.demo',
            'perfil'=> 'operador',
        ],
    ];

    return $users;
}

function nexoDestinosPermitidos(): array
{
    return [
        'index.php',
        'admin.php',
        'usuario.php',
        'pay.php',
        'ident.php',
        'energy.php',
    ];
}
