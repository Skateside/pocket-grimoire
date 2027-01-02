<?php

namespace App\Model;

use App\Service\Misc;

class TranslationTextModel
{
    public function __construct(
        protected Misc $misc,
    ) {
    }

    /**
     * Creates the array structure out of the parsed data from the Google Docs
     * file.
     *
     * @phpstan-type NestedArray array<string, string|NestedArray>
     * @param array<array{string, string}> $parsed Parsed data.
     * @param string $locale Locale code for replacements.
     * @param NestedArray $array Base array to extend.
     * @return NestedArray Created array.
     */
    public function createArray(
        array $parsed, 
        string $locale,
        array $array = [],
    ): array {
        $replacements = $this->getReplacements($locale);

        foreach ($parsed as $row) {
            list($key, $value) = $row;

            if (array_key_exists($key, $replacements)) {
                $value = $this->misc->supplant($value, $replacements[$key]);
            }

            $this->misc->setArrayValue($array, $key, $value);
        }

        return $array;
    }

    /**
     * Gets the replacements for keys with placeholders, which might be specific
     * to a given locale.
     *
     * @param string $locale Locale whose replacements should be returned.
     * @return array<string, string[]> Replacements.
     */
    protected function getReplacements(string $locale): array
    {
        $replacements = [
            'sheet.credit' => [
                'https://bloodontheclocktower.com/',
                'https://www.thepandemoniuminstitute.com/',
            ],
            'sheet.count_plus' => [
                '%count%',
            ],
            'grimoire.export.markup' => [
                'https://the-grim.netlify.app/',
            ],
            'acknowledgements.acknowledgements.0' => [
                'https://bloodontheclocktower.com/',
                'https://www.thepandemoniuminstitute.com/',
            ],
            'acknowledgements.acknowledgements.1' => [
                'http://bignose.whitetree.org/projects/botc/diy/',
            ],
            'acknowledgements.acknowledgements.2' => [
                'https://fontawesome.com/v5.15/icons',
            ],
            'acknowledgements.acknowledgements.3' => [
                'https://www.clocktower.online',
                'https://bloodontheclocktower.com/',
            ],
            'acknowledgements.acknowledgements.4' => [
                'https://github.com/Skateside/pocket-grimoire',
                'https://bloodontheclocktower.com/buy',
            ],
            'acknowledgements.acknowledgements.5' => [
                'https://discord.gg/eU89j89',
                'https://github.com/Skateside/pocket-grimoire/issues',
            ],
            'errors.homebrew_json.not_homebrew' => [
                '%id%',
            ],
            'errors.homebrew_json.unrecognised_team' => [
                '%team%',
            ],
            'errors.homebrew_json.not_find_id' => [
                '%id%',
            ],
            'errors.homebrew_json.not_recognise_character' => [
                '%id%',
            ],
            'errors.homebrew_json.invalid_entry' => [
                '%id%',
                '%reasons%',
            ],
            'errors.homebrew_json.empty_teams' => [
                '%teams%',
            ],
            'errors.homebrew_json.invalid_property' => [
                '%property%',
                '%expected%',
                '%given%',
            ],
            'errors.url.http_status' => [
                '%code%',
            ],
        ];

        switch ($locale) {
        case 'zh_CN':
            $replacements['acknowledgements.acknowledgements.4'][1] = 'https://www.gstonegames.com/game/info-13275.html';
            break;
        }

        return $replacements;
    }
}
