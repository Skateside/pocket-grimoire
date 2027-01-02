<?php

namespace App\Translation;

use Symfony\Component\DependencyInjection\Attribute\{
    AsDecorator,
    AutowireDecorated,
};
use Symfony\Component\Translation\{
    MessageCatalogueInterface,
    TranslatorBagInterface,
};
use Symfony\Contracts\Translation\{
    LocaleAwareInterface,
    TranslatorInterface,
};

#[AsDecorator(decorates: 'translator')]
final class DomainFallbackTranslator implements TranslatorInterface, TranslatorBagInterface, LocaleAwareInterface
{
    public function __construct(
        #[AutowireDecorated]
        private readonly TranslatorInterface & TranslatorBagInterface & LocaleAwareInterface $inner,
        private readonly string $primaryDomain = 'dynamic',
        private readonly string $fallbackDomain = 'messages',
    ) {
    }

    /**
     * @param string $id
     * @param array<string, string> $parameters
     * @param ?string $domain
     * @param ?string $locale
     */
    public function trans(
        string $id,
        array $parameters = [],
        ?string $domain = null,
        ?string $locale = null,
    ): string {
        $targetDomain = $domain ?? $this->primaryDomain;

        // Only fallack if we're using the primary domain. This leaves any
        // explicitly set domains unaffected.
        if ($targetDomain === $this->primaryDomain) {
            $catalogue = $this->inner->getCatalogue($locale);

            if (!$catalogue->has($id, $this->primaryDomain)) {
                $targetDomain = $this->fallbackDomain;
            }
        }

        return $this->inner->trans($id, $parameters, $targetDomain, $locale);
    }

    public function getCatalogue(?string $locale = null): MessageCatalogueInterface
    {
        return $this->inner->getCatalogue($locale);
    }

    public function getCatalogues(): array
    {
        return $this->inner->getCatalogues();
    }

    public function setLocale(string $locale): void
    {
        $this->inner->setLocale($locale);
    }

    public function getLocale(): string
    {
        return $this->inner->getLocale();
    }
}
