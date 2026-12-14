<?php
/**
 * Ny guide 10. nov. 2026 (søgeord "kaffemaskine med termokande"). Kun filterkaffemaskiner, der brygger direkte i en termokande.
 * Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'kaffemaskine-med-termokande',
	'date'     => '2026-11-10 10:00:00',
	'keyword'  => 'kaffemaskine med termokande',
	'title'    => 'Kaffemaskine med termokande: Vores bud på de 5 bedste',
	'excerpt'  => 'En kaffemaskine med termokande brygger direkte i en isoleret kande, så kaffen holder varmen uden at stå og brænde på en plade. Her er vores bud på de 5 bedste fra de butikker, vi samarbejder med.',
	'more_cat' => 'kaffemaskine-med-termokande',
	'intro'    => <<<'HTML'
<p>Kender du det? Den første kop er god, men en time senere smager resten af kanden brændt og flad. Synderen er varmepladen under glaskanden. Den bliver ved med at varme kaffen, længe efter at brygningen er slut.</p>
<p>En kaffemaskine med termokande gør op med det. Kaffen løber direkte ned i en isoleret kande, og pladen er væk. Du kan bære kanden med ud på terrassen, ind til mødet eller over til sofaen, og kaffen holder på varmen, mens du drikker den. Her er vores bud på de 5 bedste filterkaffemaskiner med termokande fra de butikker, vi samarbejder med – fra et skarpt budgetvalg til en klassiker i rustfrit stål. Nederst får du købsrådene.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8712072794313',
			'price'   => 2199,
			'name'    => 'Moccamaster Automatic Thermo',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Termobrygger i rustfrit stål, der laver 10 kopper på 6 minutter og holder kaffen varm i kanden i 2–3 timer.',
			'why'     => <<<'HTML'
<p>Moccamaster Automatic Thermo er for dig, der vil have filterkaffe af høj kvalitet uden dikkedarer. Et kraftigt kobbervarmelegeme på 1450 W varmer vandet hurtigt op, og en fuld kande med 10 kopper er klar på 6 minutter.</p>
<p>Kaffen løber direkte ned i den medfølgende termokande på 1,25 liter, som holder den varm i 2–3 timer. Et automatisk drypstop gør, at du kan tage kanden væk midt i brygningen uden at spilde.</p>
<p>Få det bedste ud af den ved at skylle termokanden med varmt vand, før du brygger. Maskinen fås hos flere af de butikker, vi samarbejder med, så sammenlign prisen i prislisten.</p>
HTML,
			'good'    => [ 'Dig, der vil have en klassiker', 'Hurtig kaffe til hele familien', 'Kaffe, der skal række hele formiddagen' ],
			'less'    => [ 'Det stramme budget' ],
		],
		[
			'ean'     => '7044876022868',
			'eans'    => [ '7044876022868', '7044876022790' ],
			'price'   => 1899,
			'name'    => 'Wilfa Zense Alux Thermo',
			'role'    => 'Bedst til smagen',
			'reviews' => [],
			'verdict' => 'Termokaffemaskine i aluminium, der holder vandet på 92–96 °C under hele brygningen.',
			'why'     => <<<'HTML'
<p>Temperaturen på vandet er en af de største hemmeligheder bag god filterkaffe. Er vandet for koldt, trækker det for lidt smag ud af bønnerne. Wilfa Zense Alux Thermo holder bryggetemperaturen mellem 92 og 96 °C fra start til slut, så du får de nuancer frem, du har betalt for i posen.</p>
<p>Kaffen brygges direkte i en isoleret termokande, der bevarer både varme og aroma. Maskinen er i aluminium og ser stilfuld ud på køkkenbordet.</p>
<p>Den giver mest mening, hvis du køber gode bønner – fx fra en lokal rister – og vil smage forskellen på dem.</p>
HTML,
			'good'    => [ 'Dig, der køber gode bønner', 'Lyse ristninger med mange nuancer', 'Et køkken med fokus på design' ],
			'less'    => [ 'Dig, der bare vil have den billigste' ],
		],
		[
			'ean'     => '4016432427106',
			'price'   => 1497,
			'name'    => 'Gastroback Grind & Brew Pro (termo)',
			'role'    => 'Bedst med kværn',
			'reviews' => [],
			'verdict' => 'Filterkaffemaskine med integreret kværn, der brygger op til 8 kopper i en termokande i stål på 1 liter.',
			'why'     => <<<'HTML'
<p>Vil du både have friskmalede bønner og en kande, der holder varmen, er Gastroback Grind &amp; Brew Pro i termoudgaven et stærkt bud. Kværnen sidder i maskinen, så bønnerne males lige før vandet rammer dem – det er der, aromaen sidder.</p>
<p>Kaffen ender i en termokande i stål på 1 liter med plads til op til 8 kopper. Det rækker til en god morgen for to eller en lang arbejdsdag ved skrivebordet.</p>
<p>Den fås hos flere af de butikker, vi samarbejder med. Er kværnen det vigtigste for dig, så se også vores guide til <a href="/kaffemaskine-med-kvaern/">kaffemaskine med kværn</a>.</p>
HTML,
			'good'    => [ 'Friskmalet kaffe hver dag', 'Hjemmearbejde og lange dage', 'Par og små husstande' ],
			'less'    => [ 'Store familier, der vil have mange kopper' ],
		],
		[
			'ean'     => '4242005396948',
			'price'   => 700,
			'name'    => 'Bosch MyMoment med termokande',
			'role'    => 'Bedst til at styre styrken',
			'reviews' => [],
			'verdict' => 'Stilren kaffemaskine med termokande og en Aroma+-knap, så du selv bestemmer, hvor kraftig kaffen skal være.',
			'why'     => <<<'HTML'
<p>Nogle kan lide kaffen mild, andre vil have den kraftig. Bosch MyMoment har en Aroma+-knap, som lader dig skrue op for aromaen, når du har lyst til en stærkere kop – uden at du skal rode med doseringen hver gang.</p>
<p>Maskinen brygger i en termokande, så kaffen holder varmen uden plade. Designet er enkelt og sort og passer ind i de fleste køkkener.</p>
<p>Den er et godt mellemvalg, hvis du vil have termokande og lidt kontrol over smagen, men ikke vil betale for en premiummodel.</p>
HTML,
			'good'    => [ 'Dig, der varierer styrken', 'Et moderne, enkelt køkken', 'Mellemklassebudgettet' ],
			'less'    => [ 'Dig, der vil male bønnerne i maskinen' ],
		],
		[
			'ean'     => '4006508220113',
			'price'   => 515,
			'name'    => 'Melitta Easy Therm 2.0',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Prisvenlig filterkaffemaskine, der brygger 8 kopper direkte i en termokande og slukker af sig selv efter 15 minutter.',
			'why'     => <<<'HTML'
<p>Det koster ikke meget at slippe af med varmepladen og den brændte bismag. Melitta Easy Therm 2.0 er det billigste bud i vores udvalg, og den brygger kaffen direkte ned i en termokande, så den holder sig varm, efter at maskinen er færdig.</p>
<p>Der er plads til 8 kopper, hvilket passer fint til en husstand på to eller tre, eller til en formiddag ved skrivebordet. Maskinen slukker selv efter 15 minutter, så du ikke skal løbe tilbage og tjekke, om den stadig er tændt.</p>
<p>Vælg den, hvis du vil mærke, hvad en termokande gør for kaffen, uden at det tager hårdt på budgettet. Se også vores guide til <a href="/billig-kaffemaskine/">billig kaffemaskine</a> for flere prisvenlige valg.</p>
HTML,
			'good'    => [ 'Det stramme budget', 'To til tre kaffedrikkere', 'Dit første skifte til termokande' ],
			'less'    => [ 'Dig, der vil finjustere smagen', 'Store familier og mange gæster' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan finder du den rigtige kaffemaskine med termokande</h2>
<p>Alle maskinerne her brygger direkte i en isoleret kande. Men der er stor forskel på, hvor godt de trækker smagen ud af bønnerne, hvor meget de rummer, og hvor længe kanden holder varmen. Se alle <a href="/kaffemaskiner/kaffemaskine-med-termokande/">kaffemaskiner med termokande</a> med aktuelle priser.</p>
<h3>Hvorfor termokande frem for glaskande?</h3>
<p>En varmeplade bliver ved med at tilføre varme, og efter kort tid begynder kaffen at smage bittert og fladt. En termokande holder i stedet varmen inde med isolering, så smagen ændrer sig langt mindre. Du får også en kande, du kan tage med rundt – og ingen plade, der står og bruger strøm. Ulempen er, at du ikke kan se, hvor meget kaffe der er tilbage.</p>
<h3>Bryggetemperatur og tid</h3>
<p>Smagen afgøres i høj grad af vandets temperatur og af, hvor længe vandet er om at løbe igennem kaffen. Kig efter maskiner, der nævner en stabil bryggetemperatur omkring 92–96 °C. Er vandet koldere, får du en tynd og sur kop.</p>
<h3>Kapacitet</h3>
<p>Tænk på, hvor mange I er, og hvor meget I drikker. En kande på omkring 1 liter passer til to personer eller én, der arbejder hjemme. Er I flere, eller får I tit gæster, så vælg en, der kan brygge 10 kopper eller mere ad gangen.</p>
<h3>Kværn eller ej</h3>
<p>Nogle maskiner har en indbygget kværn, så du kan brygge på hele bønner. Det giver mere aroma, men maskinen fylder mere og kræver lidt mere rengøring. Læs mere i vores guide til <a href="/kaffemaskine-med-kvaern/">kaffemaskine med kværn</a>, og find gode <a href="/kaffe/hele-kaffeboenner/">hele kaffebønner</a> at fylde i den.</p>
<h3>Få termokanden til at holde varmen længere</h3>
<p>Skyl kanden med kogende vand lige før brygningen, så stålet ikke stjæler varmen fra kaffen. Skru låget godt på, og lad være med at åbne den unødigt. Rens kanden jævnligt med lidt opvaskemiddel eller en kanderens, så gamle kaffeolier ikke giver bismag, og husk at <a href="/baristaudstyr/afkalkning/">afkalke maskinen</a>.</p>
<p>Vil du hellere beholde din nuværende maskine, kan du hælde kaffen over i en separat termokande – se vores bud på den <a href="/bedste-termokande/">bedste termokande</a>. Og vil du se kaffemaskiner af alle slags, så læs vores guide til den <a href="/bedste-kaffemaskine/">bedste kaffemaskine</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvor længe holder en termokande kaffen varm?', 'Det varierer fra model til model. Flere termokander holder kaffen varm i et par timer, og du får mest ud af den, hvis du forvarmer kanden med varmt vand, før du brygger.' ],
		[ 'Smager kaffe bedre fra en kaffemaskine med termokande?', 'Den smager ikke nødvendigvis bedre lige efter brygningen, men den holder smagen længere. Uden varmeplade koger kaffen ikke videre, så kop nummer tre minder mere om kop nummer ét.' ],
		[ 'Kan man se, hvor meget kaffe der er tilbage i en termokande?', 'Som regel ikke, fordi kanden er af stål eller isoleret plast. Til gengæld kan du løfte den og mærke vægten, og kaffen holder sig varm, også når der kun er lidt tilbage.' ],
		[ 'Hvordan rengør jeg termokanden?', 'Skyl den efter brug, og rens den jævnligt med en smule opvaskemiddel eller en kanderens. Kaffeolie sætter sig på indersiden og kan give en harsk smag, hvis den får lov at blive.' ],
	],
];
