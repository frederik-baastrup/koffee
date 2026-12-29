<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Koffee handler om kaffe derhjemme: maskiner, kværne, bryggeudstyr og bønner fra de butikker, vi samarbejder med. Læs om siden og manden bag.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">God kaffe derhjemme begynder tit med et forvirrende valg: Fuldautomatisk eller portafilter? Kværn med eller uden? Koffee prøver at gøre det valg enklere.</p>

<h2>Alt det, der skal til for en kop</h2>
<p>På Koffee kan du se kaffemaskiner, espressomaskiner, kværne, stempelkander, mælkeskummere og kaffebønner side om side. Varerne kommer fra <a href="/vores-butikker/">de butikker, siden samarbejder med</a>, og linket fører dig direkte til butikken, når du har besluttet dig.</p>
<p>I <a href="/koebsguide/">guiderne</a> går vi et spadestik dybere. Der kan du læse, hvad der adskiller en maskine til 1.500 kr. fra en til 6.000 kr., og hvem der får glæde af forskellen.</p>

<h2>Hvem laver Koffee?</h2>
{WHO}
<p>Koffee drives af Frederik Jensen via virksomheden Mondae. Frederik står for siden, retter fejl og har det sidste ord om, hvad der bliver udgivet. Der er ikke et kafferisteri eller en maskinproducent bag.</p>

<h2>Sådan arbejder vi</h2>
<ul>
<li><strong>Uden smagsprøver:</strong> Vi har ikke brygget på maskinerne, så du får ingen smagsnoter fra os. Du får en sammenligning af det, der kan måles og dokumenteres. Se <a href="/saadan-vaelger-vi-produkter/">hvordan vi vælger</a>.</li>
<li><strong>Med AI som skribent:</strong> Tekster bliver udarbejdet med AI på baggrund af butikkernes data. Et automatisk tjek sørger for, at tallene i produktteksterne passer med kilden.</li>
<li><strong>Med provision:</strong> Siden er gratis for dig, fordi butikkerne betaler os for salg, vi har sendt videre. <a href="/saadan-tjener-vi-penge/">Læs, hvordan det fungerer</a>.</li>
<li><strong>Med tydelige annoncer:</strong> Enkelte artikler er betalt af en annoncør. De er mærket "Annonce".</li>
</ul>

<h2>Har du et spørgsmål?</h2>
<p>Send en mail til {MAIL}, hvis du savner en maskine eller har set en fejl. Gælder det en vare, du allerede har bestilt, så kontakt butikken, for vi kan ikke se din ordre.</p>
{FACTS}
HTML,
];
