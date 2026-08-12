<?php
/**
 * Produtos fictícios do hub. Conteúdo de demonstração para portfólio.
 */
return [
    [
        'nome'  => 'Nexo Log',
        'tag'   => 'Operação logística e rastreio',
        'logo'  => 'logoLog',
        'ajuda' => [
            'operador' => 'usuario.php',
            'admin'    => 'admin.php',
        ],
        'ativo' => true,
    ],
    [
        'nome'  => 'Nexo ID',
        'tag'   => 'Identidade e certificados',
        'logo'  => 'logoId',
        'ajuda' => [
            'operador' => null,
            'admin'    => 'ident.php',
        ],
        'ativo' => true,
    ],
    [
        'nome'  => 'Nexo TV',
        'tag'   => 'Mídia e sinalização',
        'logo'  => 'logoTv',
        'ajuda' => [
            'operador' => null,
            'admin'    => null,
        ],
        'ativo' => false,
    ],
    [
        'nome'  => 'Nexo Pay',
        'tag'   => 'Conta, Pix e boletos',
        'logo'  => 'logoPay',
        'ajuda' => [
            'operador' => null,
            'admin'    => 'pay.php',
        ],
        'ativo' => true,
    ],
    [
        'nome'  => 'Nexo Energy',
        'tag'   => 'Indicação e leads de energia',
        'logo'  => 'logoEnergy',
        'ajuda' => [
            'operador' => null,
            'admin'    => 'energy.php',
        ],
        'ativo' => true,
    ],
];
