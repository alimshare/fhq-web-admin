<?php

namespace App\Support;

use App\Setting;

/**
 * Catatan perkembangan santri terstruktur (disimpan sebagai JSON di peserta.notes_json).
 *
 * Struktur bagian diambil dari setting `raport_structured_notes_template`:
 *  - bagian dengan key "childs"  => daftar poin dinamis
 *  - bagian dengan key "content" => teks paragraf
 */
class StructuredNotes
{
    const SETTING_ENABLED = 'raport_structured_notes';
    const SETTING_TEMPLATE = 'raport_structured_notes_template';

    /**
     * Section "Pesan Dari Pengajar" = kolom peserta.note (satu sumber kebenaran).
     * notes_json hanya menyimpan salinannya agar format JSON tetap lengkap.
     */
    const MESSAGE_ID = 'notes';

    const MAX_ITEMS = 30;
    const MAX_ITEM_LENGTH = 500;
    const MAX_CONTENT_LENGTH = 3000;

    const DEFAULT_TEMPLATE = [
        ['id' => 'progress', 'label' => 'Perkembangan Semester Ini', 'childs' => []],
        ['id' => 'improvement', 'label' => 'Catatan Pembinaan', 'childs' => []],
        ['id' => 'target', 'label' => 'Target Semester Berikutnya', 'childs' => []],
        ['id' => 'notes', 'label' => 'Pesan Dari Pengajar', 'content' => ''],
    ];

    public static function enabled(): bool
    {
        return (bool) Setting::get(self::SETTING_ENABLED, false);
    }

    /**
     * Template bagian; fallback ke DEFAULT_TEMPLATE jika setting kosong/tidak valid.
     */
    public static function template(): array
    {
        $raw = Setting::get(self::SETTING_TEMPLATE);
        $sections = [];
        $seen = [];

        if (is_array($raw)) {
            foreach ($raw as $section) {
                if (!is_array($section)
                    || !isset($section['id']) || !is_string($section['id'])
                    || !preg_match('/^[a-z0-9_]+$/', $section['id'])
                    || isset($seen[$section['id']])
                    || !(array_key_exists('childs', $section) || array_key_exists('content', $section))) {
                    continue;
                }
                $seen[$section['id']] = true;
                $label = isset($section['label']) && is_string($section['label']) && trim($section['label']) !== ''
                    ? trim($section['label']) : $section['id'];

                $sections[] = array_key_exists('childs', $section)
                    ? ['id' => $section['id'], 'label' => $label, 'childs' => []]
                    : ['id' => $section['id'], 'label' => $label, 'content' => ''];
            }
        }

        return !empty($sections) ? $sections : self::DEFAULT_TEMPLATE;
    }

    public static function emptyNotes(): array
    {
        return self::template();
    }

    /**
     * Bentuk data final dari input mentah, mengikuti template saat ini.
     */
    public static function normalize($input): array
    {
        $byId = [];
        if (is_array($input)) {
            foreach ($input as $section) {
                if (is_array($section) && isset($section['id']) && is_string($section['id'])) {
                    $byId[$section['id']] = $section;
                }
            }
        }

        $result = [];
        foreach (self::template() as $section) {
            $given = $byId[$section['id']] ?? [];

            if (array_key_exists('childs', $section)) {
                $section['childs'] = self::cleanItems($given['childs'] ?? []);
            } else {
                $section['content'] = self::cleanText($given['content'] ?? '', self::MAX_CONTENT_LENGTH);
            }
            $result[] = $section;
        }

        return $result;
    }

    /**
     * Gabungkan JSON tersimpan ke template saat ini (label/urutan ikut setting).
     * $message (peserta.note) menjadi isi section "notes"; jika kosong, pakai salinan di JSON
     * (data lama sebelum note dijadikan sumber).
     */
    public static function decode(?string $json, ?string $message = null): array
    {
        $data = $json ? json_decode($json, true) : null;
        $notes = self::normalize(is_array($data) ? $data : []);

        $message = self::cleanText($message ?? '', self::MAX_CONTENT_LENGTH);

        return $message !== '' ? self::withMessage($notes, $message) : $notes;
    }

    public static function hasMessageSection(): bool
    {
        foreach (self::template() as $section) {
            if ($section['id'] === self::MESSAGE_ID && array_key_exists('content', $section)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Isi pesan (section "notes") dari hasil normalize/decode.
     */
    public static function message(array $notes): string
    {
        foreach ($notes as $section) {
            if ($section['id'] === self::MESSAGE_ID && array_key_exists('content', $section)) {
                return (string) $section['content'];
            }
        }

        return '';
    }

    public static function withMessage(array $notes, string $message): array
    {
        foreach ($notes as &$section) {
            if ($section['id'] === self::MESSAGE_ID && array_key_exists('content', $section)) {
                $section['content'] = self::cleanText($message, self::MAX_CONTENT_LENGTH);
            }
        }

        return $notes;
    }

    /**
     * Terapkan catatan ke model peserta (belum disimpan): pesan -> note, salinan lengkap -> notes_json.
     */
    public static function applyTo($peserta, array $notes): void
    {
        if (self::hasMessageSection()) {
            $message = self::message($notes);
            $peserta->note = $message !== '' ? $message : null;
        }

        $peserta->notes_json = self::hasContent($notes) ? json_encode($notes, JSON_UNESCAPED_UNICODE) : null;
    }

    /**
     * Samakan salinan pesan di notes_json dengan nilai note terbaru (dipakai form edit nilai massal).
     */
    public static function syncJsonMessage(?string $json, ?string $message): ?string
    {
        if (!$json || !self::hasMessageSection()) {
            return $json;
        }

        $notes = self::withMessage(self::decode($json), (string) $message);

        return self::hasContent($notes) ? json_encode($notes, JSON_UNESCAPED_UNICODE) : null;
    }

    public static function hasContent(array $notes): bool
    {
        foreach ($notes as $section) {
            if (!empty($section['childs']) || trim($section['content'] ?? '') !== '') {
                return true;
            }
        }

        return false;
    }

    protected static function cleanItems($items): array
    {
        if (!is_array($items)) {
            return [];
        }

        $clean = [];
        foreach ($items as $item) {
            $text = self::cleanText($item, self::MAX_ITEM_LENGTH);
            if ($text !== '') {
                $clean[] = $text;
            }
            if (count($clean) >= self::MAX_ITEMS) {
                break;
            }
        }

        return $clean;
    }

    protected static function cleanText($value, int $max): string
    {
        if (!is_scalar($value)) {
            return '';
        }

        return trim(mb_substr(trim((string) $value), 0, $max));
    }
}
