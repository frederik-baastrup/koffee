<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Koffee handler om kaffe derhjemme: maskiner, kværne, bryggeudstyr og bønner fra de butikker, vi samarbejder med. Læs om siden og manden bag.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Koffee handler om god kaffe derhjemme. Her finder du alt fra den første stempelkande til espressomaskinen med indbygget kværn, samlet fra flere butikker.</p>

<h2>Hvad er Koffee?</h2>
<p>Koffee er en side for kaffedrikkere på alle niveauer. Måske vil du bare have en god kande filterkaffe om morgenen. Måske drømmer du om at lave en cortado som på din yndlingscafé. Uanset hvad kan du her se udstyret side om side og få en fornemmelse af, hvad der er på markedet.</p>
<p>Du finder kaffemaskiner, espressomaskiner, kværne, bryggeudstyr, mælkeskummere, kopper og bønner fra <a href="/vores-butikker/">de butikker, Koffee samarbejder med</a>. Priserne følger butikkernes og bliver opdateret dagligt.</p>

<h2>Bliv klogere på kaffe</h2>
<p>Vores <a href="/koebsguide/">købsguider</a> hjælper dig med de store valg: fuldautomatisk eller portafilter, elektrisk eller manuel kværn, glaskande eller termokande. Ved siden af ligger artikler om brygning, bønner og kaffekultur til de rolige stunder med koppen i hånden.</p>

<h2>Hvem laver Koffee?</h2>
{WHO}
<p>Frederik Jensen er redaktør på Koffee, og siden hører under hans virksomhed, Mondae. Målet er at gøre kaffeverdenen lidt mere overskuelig, så du kan bruge tiden på at nyde koppen.</p>

<h2>Praktisk</h2>
<p>Koffee er gratis at bruge. Vælger du et produkt, sender vi dig videre til butikken, hvor du gennemfører købet, og vi får en provision af salget. Se også, <a href="/saadan-vaelger-vi-produkter/">hvordan vi udvælger produkter til guiderne</a>, og <a href="/saadan-tjener-vi-penge/">hvordan økonomien hænger sammen</a>.</p>

<h2>Skriv til Koffee</h2>
<p>Forslag, spørgsmål og gode kaffehistorier kan sendes til {MAIL}.</p>
{FACTS}
HTML,
];
