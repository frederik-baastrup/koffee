<?php
/**
 * Ny købsguide (30. nov. 2026): kaffefiltre. Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-kaffefiltre',
	'date'     => '2026-11-30 12:00:00',
	'keyword'  => 'kaffefiltre',
	'title'    => 'Kaffefiltre: Vores bud på de 5 bedste',
	'excerpt'  => 'Det rigtige kaffefilter gør forskellen på en ren og en kedelig kop. Her er vores bud på de 5 bedste kaffefiltre fra de butikker, vi samarbejder med – til filterkaffemaskinen, V60 og uden papir.',
	'more_cat' => 'kaffebrygning',
	'intro'    => <<<'HTML'
<p>Et kaffefilter er billigt, men det er en del af kaffen, som mange glemmer at tænke over. Filteret afgør, hvor meget olie og små partikler der slipper igennem til koppen, hvor hurtigt vandet løber, og om kaffen smager rent eller tungt. Og så skal filteret naturligvis passe til din bryggemetode, ellers er det til ingen nytte.</p>
<p>Her er vores bud på de 5 bedste kaffefiltre fra de butikker, vi samarbejder med. Du finder klassiske 1x4-filtre til filterkaffemaskinen, to forskellige størrelser til V60-pour-over, et pyramidefilter og et genanvendeligt metalfilter, hvis du vil undvære papir. Nederst får du vores råd til størrelser, ubleget eller bleget papir og kompatibilitet.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4006508122394',
			'price'   => 35,
			'name'    => 'Melitta Original kaffefilter 1x4 ubleget',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Klassisk 1x4-kaffefilter til filterkaffemaskinen, i ubleget papir.',
			'why'     => <<<'HTML'
<p>Melitta Original 1x4 er det filter, som de fleste kender fra køkkenet. Melitta bygger sin ide på tre patenterede aromazoner, som skal hjælpe kaffesmagen med at udfolde sig. Filteret er ubleget, så papiret ikke er hvidt, og det er et godt standardvalg til de fleste filterkaffemaskiner.</p>
<p>Størrelsen 1x4 er den mest udbredte til filterkaffemaskiner og tragte, og det gør det nemt at finde igen, når pakken er brugt. Hvis du bare vil have et pålideligt filter til hverdagen, er dette det sted, du starter.</p>
HTML,
			'good'    => [ 'Filterkaffemaskinen derhjemme', 'Dem, der vil have et enkelt standardfilter' ],
			'less'    => [ 'Dig, der brygger pour-over i en V60' ],
		],
		[
			'ean'     => '4977642730823',
			'price'   => 29,
			'name'    => 'Hario Pegasus papirfilter 02 hvide, 100 stk.',
			'role'    => 'Bedst til V60-pour-over',
			'reviews' => [],
			'verdict' => 'Hvide papirfiltre i størrelse 02, udviklet til at fremhæve de fineste smagsnuancer i pour-over.',
			'why'     => <<<'HTML'
<p>Når du brygger pour-over med Hario Pegasus-metoden, er papirfilteret afgørende for resultatet i koppen. Disse hvide filtre i størrelse 02 er udviklet til at fremhæve de fineste smagsnuancer i din kaffe og giver en ren smag med præcis filtrering.</p>
<p>Pakken indeholder 100 stk., så du har filtre til mange brygninger. Tjek altid, at filteret passer til netop din dripper.</p>
HTML,
			'good'    => [ 'Pour-over i størrelse 02', 'Dig, der vil have en ren kop' ],
			'less'    => [ 'Dig, der bruger filterkaffemaskine' ],
		],
		[
			'ean'     => '4977642730854',
			'price'   => 45,
			'name'    => 'Hario Pegasus papirfilter 03 natur, 100 stk.',
			'role'    => 'Størrelse 03 i ubleget papir',
			'reviews' => [],
			'verdict' => 'Ublegede papirfiltre i størrelse 03, der opfanger uønskede olier og lader kaffens karakter komme igennem.',
			'why'     => <<<'HTML'
<p>Pegasus Papirfilter 03 fra Hario inviterer kaffens reneste smagsnuancer ind i din kop. Det ublegede papir fungerer som en præcis barriere, der nænsomt opfanger uønskede olier og lader kaffens egen karakter skinne igennem.</p>
<p>Størrelse 03 er til de større drippere, når du vil brygge flere kopper ad gangen. Som de andre i serien leveres de i pakker med 100 stk..</p>
HTML,
			'good'    => [ 'Større V60-drippere', 'Dig, der foretrækker ubleget papir' ],
			'less'    => [ 'Dig, der kun brygger en enkelt kop' ],
		],
		[
			'ean'     => '4024472145768',
			'price'   => 120,
			'name'    => 'Melitta Pyramiden 202 S kaffefilter',
			'role'    => 'Det miljøvenlige valg',
			'reviews' => [],
			'verdict' => 'Pyramidefilter med dobbelt søm, 100 % kompostbart.',
			'why'     => <<<'HTML'
<p>Melitta Pyramiden er et kaffefilter til dig, der vil nyde en fyldig aroma fra friskbrygget kaffe og samtidig tage hensyn til miljøet. Filtrene har ekstra stærke dobbelte sømme og er 100 % kompostbare, så de er nemme at smide ud, når kaffen er brygget.</p>
<p>Husk at tjekke, at pyramidefiltret passer til din maskine eller tragt, før du køber. Det er et lidt dyrere filter end standardfiltrene, men dobbelt søm og muligheden for kompostering gør det til et interessant valg, hvis du prioriterer holdbarhed og miljø.</p>
HTML,
			'good'    => [ 'Miljøbevidste kaffedrikkere', 'Dem, der vil have ekstra stærke sømme' ],
			'less'    => [ 'Dig, der leder efter det billigste filter' ],
		],
		[
			'ean'     => '4977642727977',
			'price'   => 399,
			'name'    => 'Hario dobbelt filter metal dripper 02',
			'role'    => 'Uden papirfilter',
			'reviews' => [],
			'verdict' => 'Metaldripper i størrelse 02, der giver kaffe uden papirfilter – med kaffens naturlige olier.',
			'why'     => <<<'HTML'
<p>Med Hario Dobbelt Filter Metal Dripper 02 brygger du uden papirfiltre. Det betyder, at de naturlige olier og den komplekse sødme flyder direkte ned i din kop, i stedet for at blive suget op af papiret.</p>
<p>Det er et dyrere valg end en pakke papirfiltre, men du slipper for at købe nye hver gang. Kaffen får en fyldigere krop, og du sparer affald. Det er det rigtige valg, hvis du kan lide en mere kraftig kop og vil undgå papir.</p>
HTML,
			'good'    => [ 'Dig, der vil undgå papirfiltre', 'En fyldigere kop' ],
			'less'    => [ 'Dig, der vil have en helt klar og ren kaffe' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan finder du de bedste kaffefiltre</h2>
<p>De bedste kaffefiltre er dem, der passer til din bryggemetode og din maskine. Tjek først, hvilken størrelse din kaffemaskine eller dripper kræver, og vælg derefter materiale og papirtype. Se alle <a href="/kaffebrygning/kaffefilter/">kaffefiltre</a> med aktuelle priser.</p>
<h2>Størrelser: 1x4, 02 og 03</h2>
<p>Størrelsen på filteret skal passe til maskinen eller driperen. 1x4 er standard til mange filterkaffemaskiner og tragte, mens 01, 02 og 03 bruges til V60-lignende drippere i stigende størrelse. Et filter, der er for lille, kan folde sig sammen, og et for stort kan give utætheder. Se vores guide til den bedste <a href="/bedste-v60/">V60</a> og <a href="/pour-over-kaffebrygger/">pour-over kaffebrygger</a>.</p>
<h2>Ubleget eller bleget papir</h2>
<p>Ublegede filtre er brune og har intet blegemiddel, mens hvide filtre er blegede. Begge kan give en god kop. Mange skyller filteret igennem med varmt vand, før de brygger, så papirsmagen forsvinder. Det gælder især ublegede filtre.</p>
<h2>Papirfilter eller metalfilter</h2>
<p>Papirfiltre fanger olier og små partikler, så kaffen bliver ren og klar. Et metalfilter lader olier og små partikler slippe igennem, så kaffen får mere krop. Metal kan genbruges, men kræver rengøring. Overvejer du at skifte til manuel brygning, så se også guiden til <a href="/bedste-stempelkande/">stempelkande</a>.</p>
<h2>Opbevaring og kompatibilitet</h2>
<p>Opbevar filtrene tørt og lukket, så de ikke trækker lugt. Tjek, om filteret passer til din <a href="/kaffemaskiner/filterkaffemaskine/">filterkaffemaskine</a>, og mal kaffen med en passende <a href="/kaffekvaerne/">kaffekværn</a> til filter. Find friske <a href="/kaffe/hele-kaffeboenner/">hele bønner</a> for at få mest ud af filteret.</p>
HTML,
	'faq'      => [
		[ 'Hvilke kaffefiltre skal jeg købe?', 'Vælg filtre efter størrelsen på din kaffemaskine eller dripper. Til de fleste filterkaffemaskiner er 1x4 standard, mens 02 og 03 bruges til V60-lignende drippere. Melitta Original 1x4 er vores bedste samlede valg.' ],
		[ 'Hvad betyder 1x4 på et kaffefilter?', '1x4 er en størrelse, der passer til mange filterkaffemaskiner og tragte. Tallet siger noget om filterets form og størrelse, så tjek, at din maskine bruger 1x4.' ],
		[ 'Hvad er forskellen på ubleget og bleget kaffefilter?', 'Ublegede filtre er naturfarvede og ikke behandlet med blegemiddel, mens blegede filtre er hvide. Begge kan give en god kop, især hvis du skyller filteret igennem først.' ],
		[ 'Skal man skylle et kaffefilter igennem?', 'Ja, det er en god idé, især med ublegede filtre. Skyl filteret med varmt vand, før du hælder kaffe i, så papirsmagen forsvinder.' ],
		[ 'Hvad er forskellen på størrelse 02 og 03?', 'Størrelse 03 er større end 02 og bruges til større drippere, når du vil brygge flere kopper. Tjek altid, at filteret passer til din dripper.' ],
		[ 'Er kompostbare kaffefiltre bedre?', 'De er bedre for miljøet, fordi de kan komposteres efter brug. Smagsmæssigt er forskellen mindre, så vælg efter filterform og størrelse.' ],
		[ 'Er metalfilter bedre end papirfilter?', 'Ikke nødvendigvis. Et metalfilter giver en kaffe med mere krop, fordi olier slipper igennem, mens papirfilter giver en renere og klarere kop. Det er et spørgsmål om smag.' ],
		[ 'Kan jeg bruge et kaffefilter flere gange?', 'Papirfiltre skal bruges én gang. Et metalfilter kan bruges igen, hvis du rengør det grundigt efter hver brug.' ],
		[ 'Hvordan ved jeg, om et filter passer til min maskine?', 'Kig i maskinens manual eller på selve tragten, hvor størrelsen ofte står. Er du i tvivl, så tag et gammelt filter med som sammenligning.' ],
	],
];
