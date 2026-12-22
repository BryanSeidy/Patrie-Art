<?php
// Copier ce fichier en config.php (hors Git) OU le placer hors de la racine web
// et indiquer son chemin dans la variable PATRIE_CONFIG. Ne JAMAIS committer les vraies valeurs.
return [
    'app' => [
        'name'     => 'PATRIE ART',
        'url'      => 'https://patrieart.com',
        'env'      => 'production',   // production | staging | local
        'debug'    => false,          // true seulement en local
        'founded'  => 2011,
    ],
    'db' => [
        'host' => 'localhost', 'name' => '', 'user' => '', 'pass' => '', 'charset' => 'utf8mb4',
    ],
    'mail' => [
        'driver'   => 'smtp',          // smtp | log (écrit dans storage/mail, aucun envoi)
        'host'     => 'smtp.hostinger.com', 'port' => 465, 'secure' => 'ssl',
        'user'     => 'site@patrieart.com', 'pass' => '',
        'from'     => 'site@patrieart.com', 'from_name' => 'PATRIE ART',
        'recipients' => [              // destinataire selon le type de demande
            'general'      => 'contact@patrieart.com',
            'partenariat'  => 'partenariats@patrieart.com',
            'ecole'        => 'partenariats@patrieart.com',
            'inscription'  => 'inscriptions@patrieart.com',
            'benevolat'    => 'inscriptions@patrieart.com',
            'artiste'      => 'contact@patrieart.com',
            'presse'       => 'presidence@patrieart.com',
        ],
    ],
    'security' => [
        'trusted_proxy' => false,
        'rate_limit_contact' => ['max' => 5, 'window' => 3600],
    ],
    'integrations' => ['api_enabled' => false],
    'donate' => [
        'helloasso_url' => '', // URL HelloAsso vérifiée par l'association (vide = bouton masqué sur /soutenir)
    ],
];
