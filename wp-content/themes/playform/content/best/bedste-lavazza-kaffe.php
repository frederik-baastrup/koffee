<?php
/**
 * Ny købsguide (30. nov. 2026). Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-lavazza-kaffe',
	'date'     => '2026-11-30 12:00:00',
	'keyword'  => 'Lavazza kaffe',
	'title'    => 'Lavazza kaffe: Vores bud på de 5 bedste',
	'excerpt'  => 'Lavazza har mange blandinger, og de lyder ens, til man kigger nærmere. Her er vores bud på de 5 bedste Lavazza-kaffer, både hele bønner og malet kaffe, fra de butikker, vi samarbejder med.',
	'more_cat' => 'kaffe',
	'intro'    => <<<'HTML'
<p>Lavazza er et af de mest kendte navne i italiensk kaffe, og sortimentet er bredt: Qualità Oro og Rossa, den økologiske Tierra, de nyere Tales-blandinger og en række espressobønner. På papiret ligner mange af dem hinanden, men smagen, ristningen og brugen er ikke ens.</p>
<p>Her er vores bud på de 5 bedste Lavazza-kaffer. Du får to af husets klassikere, en romersk inspireret blanding, en mild økologisk kaffe i kilosæk og en malet filterkaffe til dig, der ikke har en kværn. Vi forklarer, hvem hver især passer til, så du ikke ender med en blanding, der er for kraftig eller for mild.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8000070019362',
			'price'   => 109,
			'name'    => 'Lavazza Qualità Oro kaffebønner 500 g',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Husets klassiker fra 1956, i en pose på 500 gram, der fungerer til de fleste maskiner og smage.',
			'why'     => <<<'HTML'
<p>Qualità Oro er rødderne i Lavazzas sortiment. Den første signaturblanding blev skabt af Luigi Lavazza i Torino i 1956, og opskriften er gået i arv gennem generationer. Netop derfor er den et trygt valg, hvis du aldrig har drukket Lavazza før.</p>
<p>Posen på 500 gram er en god mellemstørrelse, som får bønnerne brugt, inden de mister duft. Den er et oplagt førstevalg til dig, der vil have en klassisk hverdagskaffe, som kan bruges i en maskine med kværn eller males hjemme.</p>
HTML,
			'good'    => [ 'Første gang med Lavazza', 'Hverdagskaffe til hele familien' ],
			'less'    => [ 'Dig, der vil have meget mørk og kraftig kaffe' ],
		],
		[
			'ean'     => '8000070036321',
			'price'   => 109,
			'name'    => 'Lavazza Qualità Rossa kaffebønner 500 g',
			'role'    => 'Til den fyldige smag',
			'reviews' => [],
			'verdict' => 'Klassiker med varm og fyldig smag, hvor arabica fra Brasilien giver sødme og robusta giver kraft.',
			'why'     => <<<'HTML'
<p>Rossa har sat sit præg på italiensk kaffekultur i mere end 50 år. Blandingen er kendt for sin varme og fyldige smag: Arabicabønner fra Brasilien bidrager med sødme og en rund balance, mens robusta giver styrke og krop.</p>
<p>Rossa er et godt næste skridt, hvis du vil have en varm og fyldig smag. Den passer til dig, der vil have en tydelig kaffesmag, der stadig er rund. Den fås også i kilosæk, hvis forbruget er stort.</p>
HTML,
			'good'    => [ 'Rund og fyldig kop', 'Dig, der kan lide fyldig og rund smag' ],
			'less'    => [ 'Dig, der foretrækker lyse, frugtige kaffer' ],
		],
		[
			'ean'     => '8000070083837',
			'price'   => 109,
			'name'    => 'Lavazza Tales of Roma kaffebønner 450 g',
			'role'    => 'Den romerske historie',
			'reviews' => [],
			'verdict' => 'Harmonisk blanding af arabica og robusta inspireret af Den Evige Stad, i en pose på 450 gram.',
			'why'     => <<<'HTML'
<p>Tales of Roma er en del af serien Tales, hvor hver blanding er inspireret af en italiensk by. Blandingen forener udvalgte arabica- og robustabønner og giver en balanceret og karakterfuld kop, der er lidt mere særpræget end de klassiske hverdagsblandinger.</p>
<p>Den er et godt valg, hvis du kender Oro og Rossa og er klar til at prøve noget andet, eller hvis du leder efter en gaveidé til en kaffeelsker. Posen på 450 gram er en håndterbar størrelse.</p>
HTML,
			'good'    => [ 'Dig, der vil prøve noget nyt', 'Som gave til kaffeelskere' ],
			'less'    => [ 'Dig, der vil have den billigste kilopris' ],
		],
		[
			'ean'     => '8000070009745',
			'price'   => 209,
			'name'    => 'Lavazza ¡Tierra! For Planet Organic kaffebønner 1 kg',
			'role'    => 'Mild og økologisk',
			'reviews' => [],
			'verdict' => 'Mild og frugtig kaffe med noter af blomster og tropisk frugt, mellemristet med intensitet 6/10.',
			'why'     => <<<'HTML'
<p>¡Tierra! er Lavazzas økologiske blanding. Den består af arabicabønner og er mellemristet med en intensitet på 6 ud af 10, så den er mildere end Rossa og Oro. Smagen er sødsyrlig med noter af blomster og tropisk frugt, hvilket gør den til en lettere kop end de fleste klassiske italienske blandinger.</p>
<p>Kilosækken er til dig, der drikker meget, og som vil have en økologisk kaffe til hverdagsbrug. Den passer især godt til filter og stempelkande, hvor de frugtige noter kommer frem.</p>
HTML,
			'good'    => [ 'Økologisk kaffe til filter og stempelkande', 'Store kaffedrikkere' ],
			'less'    => [ 'Dig, der vil have en mørk, kraftig espresso' ],
		],
		[
			'ean'     => '8000070028050',
			'price'   => 69,
			'name'    => 'Lavazza Qualità Oro filterkaffe 340 g',
			'role'    => 'Malet kaffe til filtermaskinen',
			'reviews' => [],
			'verdict' => 'Malet Qualità Oro til filterbrygning, så du kan få Lavazza-smagen uden kværn.',
			'why'     => <<<'HTML'
<p>Den malede udgave af Qualità Oro er lavet til filterbrygning. Det er den hurtigste vej til Lavazza-kaffe, hvis du har en almindelig filterkaffemaskine og ikke vil investere i en kværn. Du får blandingen fra 1956 i en pose på 340 gram og en lav pris.</p>
<p>Kaffen er den mest praktiske i hverdagen, men husk, at malet kaffe taber aroma hurtigere end hele bønner. Luk posen godt, og brug den inden for et par uger efter åbning.</p>
HTML,
			'good'    => [ 'Filterkaffemaskinen', 'Dig, der ikke har en kværn' ],
			'less'    => [ 'Dig, der vil male friskt til hver kop' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du mellem Lavazzas kaffer</h2>
<p>Lavazza sælger både hele bønner, malet kaffe og kapsler. Vælger du mellem blandingerne, er det smagsprofil, ristning og din maskine, der afgør, hvad der passer. Se alle <a href="/kaffe/hele-kaffeboenner/">hele kaffebønner</a>, hvis du vil sammenligne med andre mærker.</p>
<h3>Qualità Oro eller Rossa?</h3>
<p>Oro er husets originale blanding fra 1956, mens Rossa er kendt for sin varme og fyldige smag med sødme fra brasiliansk arabica og kraft fra robusta. Rossa er derfor et godt bud, hvis du vil have en rund og fyldig kop.</p>
<h3>Hele bønner eller malet</h3>
<p>Hele bønner giver den friskeste smag, men kræver en maskine med kværn eller en separat <a href="/bedste-kaffekvaern/">kaffekværn</a>. Malet kaffe er nemmere og passer til filtermaskinen, men aromaen forsvinder hurtigere efter åbning. Har du en fuldautomatisk maskine, kan du vælge hele bønner med god samvittighed.</p>
<h3>Mild eller kraftig</h3>
<p>Intensitet er et brugbart pejlemærke. Tierra er opgivet til 6 ud af 10 og er mild og frugtig. Espressoblandinger som Barista-serien er lavet til espressomaskinen. Til hverdagskaffe med filter eller stempelkande er de mildere blandinger ofte nemmest at holde af, mens espressoblandinger er til espressomaskinen. Se vores guide til <a href="/bedste-espressoboenner/">espressobønner</a>, hvis det er den vej, du går.</p>
<h2>Sådan får du mest ud af Lavazza-kaffen</h2>
<p>Opbevar posen tæt lukket ved stuetemperatur, og brug friskt, koldt vand uden for meget kalk. Har du en fuldautomatisk maskine, så hold den afkalket. Se vores guide til <a href="/bedste-afkalkningsmiddel/">afkalkningsmiddel</a>. Til filterbrygning kan en god <a href="/bedste-filterkaffemaskine/">filterkaffemaskine</a> gøre en mærkbar forskel.</p>
HTML,
	'faq'      => [
		[ 'Hvilken Lavazza-kaffe er bedst?', 'Det afhænger af smag og maskine, men Qualità Oro er det trygge førstevalg til de fleste. Er du til fyldig og kraftig kaffe, så prøv Qualità Rossa.' ],
		[ 'Hvad er forskellen på Lavazza Oro og Rossa?', 'Oro er husets originale blanding fra 1956, mens Rossa er kendt for en varm og fyldig smag med sødme og kraft. Prøv Rossa, hvis du kan lide en fyldig kop.' ],
		[ 'Er Lavazza kaffe god til fuldautomatiske maskiner?', 'Ja, mange af Lavazzas bønneblandinger bruges i fuldautomatiske maskiner. Vælg en blanding, der passer til din smag, og tjek, at bønnerne er hele.' ],
		[ 'Hvilken Lavazza kaffe er mildest?', 'Lavazza ¡Tierra! For Planet er opgivet til en intensitet på 6 ud af 10 og er mild og frugtig. Qualità Oro er en klassiker, der passer til de fleste.' ],
		[ 'Hvornår blev Lavazza Qualità Oro skabt?', 'Luigi Lavazza skabte den første signaturblanding, Qualità Oro, i 1956 i Torino. Opskriften er siden gået i arv gennem generationer.' ],
		[ 'Er Lavazza økologisk?', 'Nogle blandinger er, fx ¡Tierra! For Planet Organic. De fleste andre Lavazza-blandinger er ikke økologiske, så tjek posen.' ],
		[ 'Kan jeg bruge Lavazza espressobønner til filterkaffe?', 'Ja, det kan du. Smagen bliver typisk mørkere og kraftigere, end hvis du bruger en filterblanding.' ],
		[ 'Skal Lavazza-bønner males før brug?', 'Hele bønner skal males, enten i maskinens kværn eller i en separat kværn. Vil du undgå det, kan du vælge malet kaffe som Qualità Oro filterkaffe.' ],
		[ 'Hvor længe kan man opbevare Lavazza kaffe?', 'Hele bønner holder bedst, når posen er lukket og står mørkt og tørt. Malet kaffe taber aroma hurtigere, så brug den inden for få uger efter åbning.' ],
	],
];
