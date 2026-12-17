<?php

namespace App\Support;

use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\TemplateProcessor;

/**
 * TemplateProcessor that keeps the generated XML valid whatever the values contain.
 */
class XmlSafeTemplateProcessor extends TemplateProcessor
{
    public function __construct($documentTemplate)
    {
        // PhpWord inserts values raw unless this is enabled
        Settings::setOutputEscapingEnabled(true);

        parent::__construct($documentTemplate);
    }

    public function setValue($search, $replace, $limit = self::MAXIMUM_REPLACEMENTS_DEFAULT)
    {
        // Drop control characters that XML 1.0 forbids, even when escaped
        $replace = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', is_array($replace) ? $replace : (string) $replace);

        parent::setValue($search, $replace, $limit);
    }

    /**
     * Gandakan blok ${$block} ... ${/$block} sebanyak $items; tiap ${$itemVar} diisi satu item.
     * Daftar kosong menghapus blok. Nilai di-escape seperti setValue().
     */
    public function cloneList($block, $itemVar, array $items)
    {
        $rows = [];
        foreach ($items as $item) {
            $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $item);
            $rows[] = [$itemVar => htmlspecialchars($text, ENT_QUOTES | ENT_XML1, 'UTF-8')];
        }

        // 0 klon + tanpa replacements = blok dihapus
        $this->cloneBlock($block, 0, true, false, empty($rows) ? null : $rows);
    }
}
