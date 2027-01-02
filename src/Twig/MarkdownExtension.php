<?php

namespace App\Twig;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\InlinesOnly\InlinesOnlyExtension;
use League\CommonMark\MarkdownConverter;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class MarkdownExtension extends AbstractExtension
{
    private MarkdownConverter $converter;

    public function __construct()
    {
        $settings = [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ];
        $environment = new Environment($settings);
        $environment->addExtension(new InlinesOnlyExtension());
        $this->converter = new MarkdownConverter($environment);
    }

    /**
     * @return TwigFilter[]
     */
    public function getFilters(): array
    {
        return [
            new TwigFilter(
                'markdown_to_html_inline',
                [$this, 'convertInline'],
                ['is_safe' => ['html']],
            ),
        ];
    }

    public function convertInline(string $markdown): string
    {
        return $this->converter->convert($markdown)->getContent();
    }
}
