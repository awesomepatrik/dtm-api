<?php

use Illuminate\Database\Seeder;
use App\TextChange;
use App\Template;

class TextChangesTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $ats_changes = [
            ['text' => "girkasse", 'replace' => "gearkasse", 'scope' => "all"],
            ['text' => "<p>", 'replace' => "<br />", 'scope' => "all"],
            ['text' => "</p>", 'replace' => "", 'scope' => "all"],
            ['text' => "SE VIDEO PÅ VÅRE HJEMMESIDER", 'replace' => "", 'scope' => "all"],
            ['text' => "Våre salgsrådgivere er til enhver tid på veien i Norge og Sverige!", 'replace' => "", 'scope' => "all"],
            ['text' => "Har du noe du skulle ha solgt? Ta kontakt med oss på 401 26 000 eller post@ats.no.", 'replace' => "", 'scope' => "all"],
            ['text' => "ATS Norway AS er eksperter på trygge og raske salgsprosesser, og våre selgere har Norges lengste erfaring i salg av tyngre utstyr til inn og utland.", 'replace' => "", 'scope' => "all"],
            ['text' => "Om vi ikke får solgt objektet for deg innen rimelig tid, koster våre tjenester ingenting. Det er vår salgsgaranti!", 'replace' => "", 'scope' => "all"],
            ['text' => "<a href='https://ats.no/{id}'>Se ats.no/{id} for flere bilder.</a>", 'replace' => "{id}", 'scope' => "beskrivelse"],
            ['text' => "<a href='https://atssweden.se/{id}'>Se atssweden.se/{id} för mer bilder.</a>", 'replace' => "{id}", 'scope' => "beskrivelse"],
        ];

        $jensen_changes = [
            ['text' => "<![CDATA[", 'replace' => "", 'scope' => "all"],
            ['text' => "]]>", 'replace' => "", 'scope' => "all"],
        ];

        $ats_template = Template::where('name', 'ats_xml_template')->first();
        foreach($ats_changes as $text)
        {
            $change = new TextChange($text);
            $ats_template->text_changes()->save($change);
        }

        $jensen_template = Template::where('name', 'jensen_xml_template')->first();
        foreach($jensen_changes as $text)
        {
            $change = new TextChange($text);
            $jensen_template->text_changes()->save($change);
        }
    }
}
