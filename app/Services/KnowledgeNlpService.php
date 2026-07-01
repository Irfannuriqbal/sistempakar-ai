<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class KnowledgeNlpService
{
    private const FILE_PATH = 'knowledge_nlp.json';

    private array $knowledge = [];

    public function __construct()
    {
        $this->knowledge = $this->loadKnowledge();
    }

    public function getKnowledge(): array
    {
        return $this->knowledge;
    }

    public function getSynonymMap(): array
    {
        return $this->knowledge['synonyms'] ?? [];
    }

    public function getCategories(): array
    {
        return $this->knowledge['categories'] ?? [];
    }

    public function getGejalaMetadata(string $code): ?array
    {
        return $this->knowledge['gejala'][$code] ?? null;
    }

    public function getHardwareExplanation(string $kerusakanName): ?array
    {
        return $this->knowledge['hardware_explanations'][$kerusakanName] ?? null;
    }

    public function getKnowledgeSummary(): array
    {
        return [
            'loaded' => !empty($this->knowledge),
            'entry_count' => count($this->knowledge['gejala'] ?? []),
            'synonym_count' => count($this->getSynonymMap()),
            'category_count' => count($this->getCategories()),
        ];
    }

    public function extractCodesFromText(string $userMessage): array
    {
        $normalized = $this->normalize($userMessage);

        if ($normalized === '') {
            return [];
        }

        $found = [];
        foreach ($this->getSynonymMap() as $phrase => $code) {
            $needle = $this->normalize($phrase);
            if ($needle !== '' && str_contains($normalized, $needle)) {
                $found[] = $code;
            }
        }

        return array_values(array_unique($found));
    }

    public function extractCodesFromKeywords(array $keywords): array
    {
        $out = [];

        foreach ($keywords as $keyword) {
            if (!is_string($keyword)) {
                continue;
            }

            $keyword = $this->normalize($keyword);
            if ($keyword === '') {
                continue;
            }

            foreach ($this->getSynonymMap() as $phrase => $code) {
                if ($this->normalize($phrase) === $keyword) {
                    $out[] = $code;
                }
            }
        }

        return array_values(array_unique($out));
    }

    public function suggestClarification(string $userMessage): ?array
    {
        $normalized = $this->normalize($userMessage);
        if ($normalized === '') {
            return null;
        }

        foreach ($this->getCategories() as $category => $data) {
            $triggers = $data['triggers'] ?? [];
            foreach ($triggers as $trigger) {
                $triggerNormalized = $this->normalize($trigger);
                if ($triggerNormalized !== '' && str_contains($normalized, $triggerNormalized)) {
                    return [
                        'category' => $category,
                        'message' => $data['message'] ?? 'Saya perlu informasi tambahan.',
                        'options' => $data['options'] ?? [],
                        'footer' => $data['footer'] ?? 'Silakan pilih yang paling sesuai.',
                    ];
                }
            }
        }

        return null;
    }

    private function loadKnowledge(): array
    {
        $file = storage_path('app/' . self::FILE_PATH);

        if (!File::exists($file)) {
            return [];
        }

        $content = File::get($file);
        $decoded = json_decode($content, true);

        if (!is_array($decoded)) {
            return [];
        }

        return $decoded;
    }

    private function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^\pL\pN]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
        return trim($text);
    }
}
