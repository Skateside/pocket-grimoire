<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use App\Enums\CommunityTranslationEnum;
use App\Model\{
    LocalesModel,
    TranslationTextModel,
};
use App\Service\{
    Csv,
    Fetch,
    Misc,
    Storage,
};

#[AsCommand(name: 'pocket-grimoire:localise')]
class LocaliseCommand extends Command
{
    protected LocalesModel $localesModel;
    protected TranslationTextModel $textModel;
    protected Csv $csv;
    protected Fetch $fetch;
    protected Misc $misc;
    protected Storage $storage;

    public function __construct(
        LocalesModel $localesModel,
        TranslationTextModel $textModel,
        Csv $csv,
        Fetch $fetch,
        Misc $misc,
        Storage $storage,
    ) {
        $this->localesModel = $localesModel;
        $this->textModel = $textModel;
        $this->csv = $csv;
        $this->fetch = $fetch;
        $this->misc = $misc;
        $this->storage = $storage;

        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $locales = $this->localesModel->getLocales();
        $count = count($locales);

        foreach ($locales as $index => $locale) {
            $number = $index + 1;
            $code = $locale['code'];

            if ($output->isVerbose()) {
                $io->writeln("Fetching <comment>{$code}</comment> ({$number} of {$count})");
            }

            // Read the data from the Google Docs.

            $response = $this->getData($locale['community']['texts']);

            if ($response['error']) {
                $io->error($response['error']);
                continue;
            }

            // Get the existing translation as a base if possible.

            $messages = "messages.{$code}.yaml";
            $messagesArray = [];

            if ($this->storage->exists(Storage::LOCATION_TRANSLATIONS, $messages)) {
                $messagesArray = $this->storage->readYaml(Storage::LOCATION_TRANSLATIONS, $messages);
            } else {
                $io->warning("File {$messages} does not exist");
            }

            // Extend the base with the retrieved translation, writing the result.

            $dynamic = "dynamic.{$code}.yaml";
            $array = $this->textModel->createArray($response['data'], $code, $messagesArray);
            $response = $this->storage->writeYaml(Storage::LOCATION_TRANSLATIONS, $dynamic, $array);

            if ($response === false) {
                $io->error("Failed to write {$dynamic}");
                continue;
            }

            if ($output->isVerbose()) {
                $io->writeln("File written as <comment>{$dynamic}</comment>");
            }
        }

        $io->success('Complete');
        return Command::SUCCESS;
    }

    /**
     * Gets the data from the Google Docs for the given tab name.
     *
     * @param string $tabName Tab name for the text translations.
     * @return array{
     *  error: ?string,
     *  data: ?array<array{string, string}>,
     * } Response data.
     */
    protected function getData(string $tabName): array
    {
        $response = [
            'error' => null,
            'data' => null,
        ];
        $url = sprintf(CommunityTranslationEnum::TEXTS->value, $tabName);
        $contents = $this->fetch->getContents($url);

        if (($error = $this->fetch->getLastError()) !== '') {
            $response['error'] = $error;
            return $response;
        }

        $parsed = $this->csv->parse($contents);
        
        if (!count($parsed) || count($parsed[0]) < 2) {
            $response['error'] = "Unable to find tab '{$tabName}'";
            return $response;
        }

        // Drop the headings, we don't need them.
        $response['data'] = array_slice($parsed, 1);

        return $response;
    }
}
