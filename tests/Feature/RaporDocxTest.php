<?php

namespace Tests\Feature;

use App\Http\Controllers\HalaqohController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use ZipArchive;

class RaporDocxTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
        ]);

        // view_peserta is a database view in production; a plain table is enough here
        Schema::create('view_peserta', function ($table) {
            $table->integer('peserta_id');
            $table->integer('program_id');
            foreach ([
                'santri_name', 'nis', 'program_name', 'semester_name', 'pengajar_name', 'catatan', 'status', 'gender',
                'nilai_uts_praktek', 'nilai_uts_teori', 'nilai_uas_praktek', 'nilai_uas_teori', 'kehadiran', 'khatam',
            ] as $column) {
                $table->string($column)->nullable();
            }
            $table->softDeletes();
        });

        File::ensureDirectoryExists(storage_path('export'));
    }

    public function test_report_with_special_characters_is_valid_xml()
    {
        $special = 'A & B < C > D " E \' F';

        DB::table('view_peserta')->insert([
            'peserta_id' => 1,
            'program_id' => 1,
            'santri_name' => "Santri $special",
            'nis' => "NIS $special",
            'program_name' => "Program $special",
            'semester_name' => "Semester $special",
            'pengajar_name' => "Pengajar $special",
            // control characters that XML 1.0 forbids, as left behind by copy-paste
            'catatan' => "Catatan $special\x00\x01\x08\x0B\x0C\x0E\x1F selesai &amp;",
            'status' => "Status $special",
            'gender' => 'MALE',
            'nilai_uts_praktek' => '80',
            'nilai_uts_teori' => '85',
            'nilai_uas_praktek' => '90',
            'nilai_uas_teori' => '95',
            'kehadiran' => '17',
            'khatam' => '2',
        ]);

        $path = (new HalaqohController)->viewRaport(request(), 1)->getFile()->getPathname();

        $zip = new ZipArchive;
        $this->assertTrue($zip->open($path));
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        unlink($path);

        $document = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $loaded = $document->loadXML($xml);
        $error = libxml_get_last_error();
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $this->assertTrue($loaded, 'word/document.xml is not valid XML: ' . ($error ? $error->message : ''));

        // values must read back exactly as typed: escaped once, not twice
        $text = $document->textContent;
        foreach (['Santri', 'NIS', 'Program', 'Semester', 'Pengajar', 'Status'] as $field) {
            $this->assertStringContainsString("$field $special", $text);
        }
        $this->assertStringContainsString("Catatan $special selesai &amp;", $text);
    }
}
