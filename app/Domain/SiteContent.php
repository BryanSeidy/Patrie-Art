<?php
declare(strict_types=1);

namespace App\Domain;

/**
 * Contenu institutionnel de la V1, en attendant l'administration (Phase 5-J).
 * Chaque chiffre porte sa source. Règle d'arbitrage : valeur la plus grande documentée par écrit (6 déc. 2026).
 * @phpstan-type Indicator array{value:string,label:string,source:string}
 */
final class SiteContent
{
    /** @return array<int,array{title:string,text:string}> */
    public static function axes(): array
    {
        return [
            ['title' => 'Éducation et transmission', 'text' => 'Ateliers de danse, de langues et d’histoire culturelle en milieu scolaire, pour que les jeunes connaissent et portent leur patrimoine.'],
            ['title' => 'Formation artistique', 'text' => 'Danse traditionnelle et patrimoniale, percussions, chant et théâtre : des formations qui transmettent des gestes et des savoir-faire.'],
            ['title' => 'Création et diffusion', 'text' => 'Spectacles vivants et festivals, dont la Nuit du Patrimoine, qui donnent à voir la création camerounaise.'],
            ['title' => 'Engagement social', 'text' => 'Des actions de sensibilisation menées dans les quartiers, avec les artistes comme relais.'],
            ['title' => 'Coopération internationale', 'text' => 'Des projets partagés avec des artistes et des institutions d’Afrique et d’Europe.'],
        ];
    }

    /** @return array<int,array{name:string,logo:string,alt:string}> */
    public static function partners(): array
    {
        return [
            ['name' => 'Institut français du Cameroun', 'logo' => '/images/Logo_IF_Cameroun.webp', 'alt' => 'Logo de l’Institut français du Cameroun'],
            ['name' => 'Fondation SGMC', 'logo' => '/images/SGMC.png', 'alt' => 'Logo de la Fondation SGMC'],
        ];
    }

    /** @return array<int,array{value:string,label:string,source:string}> */
    public static function indicators(): array
    {
        return [
            ['value' => '4 000+', 'label' => 'participants à la Nuit du Patrimoine, acte 9', 'source' => 'Rapport NDP, mai 2025'],
            ['value' => '3 000+', 'label' => 'jeunes formés aux métiers des arts', 'source' => 'Dossier de présentation de l’association'],
            ['value' => '36', 'label' => 'établissements scolaires accompagnés', 'source' => 'Dossier de présentation de l’association'],
        ];
    }
}
