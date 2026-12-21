<?php
/**
 * Ny købsguide 15. nov. 2026 (søgeord: tamper). Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-tamper',
	'date'     => '2026-11-15 12:00:00',
	'keyword'  => 'tamper',
	'title'    => 'Tamper: Vores bud på de 4 bedste',
	'excerpt'  => 'En god tamper presser kaffen jævnt i portafilteret, så espressoen løber ens fra kop til kop. Her er vores bud på de 4 bedste tampere fra de butikker, vi samarbejder med – fra den tunge ståltamper til tamperen med trykmåler.',
	'more_cat' => 'tamper',
	'intro'    => <<<'HTML'
<p>Espresso handler om små detaljer, og tampningen er en af dem, der betyder mest. Når den malede kaffe ligger skævt eller løst i portafilteret, finder vandet de nemme veje igennem. Resultatet er en kop, der kan smage både sur og bitter på samme tid. En god tamper giver dig en flad, fast kaffepuck, så vandet møder kaffen jævnt – og så bliver det meget nemmere at gentage en god kop dagen efter.</p>
<p>Her er vores bud på de 4 bedste tampere fra de butikker, vi samarbejder med. Du får en tung tamper i massivt stål, en kalibreret tamper med måtte, en tamper med trykmåler og greb i valnød og en tamper, hvor designet er i fokus. Nederst kan du læse, hvordan du finder den rigtige størrelse, og hvad du ellers skal være opmærksom på.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8061958666665',
			'price'   => 549,
			'name'    => 'Rocket tamper 58 mm',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Tamper i massivt stål med en flade på 58 mm fra Rocket Espresso – enkel, tung og solid.',
			'why'     => <<<'HTML'
<p>Rockets tamper er det, mange forestiller sig, når de tænker på en rigtig barista-tamper: et stykke massivt stål uden løse dele. Fladen måler 58 mm, som er et af de mest udbredte mål på espressomaskiner med portafilter, så den passer til mange maskiner – ikke kun Rockets egne.</p>
<p>Vægten fra det massive stål gør arbejdet lettere. Du skal ikke presse så meget selv, og det er nemmere at holde tamperen lige, så kaffepucken bliver jævn hele vejen rundt. Det er et redskab, der ikke slides op, og et naturligt skridt op fra den lette plastiktamper, der ofte følger med maskinen.</p>
HTML,
			'good'    => [ 'Maskiner med portafilter på 58 mm', 'Dig, der vil have en tung tamper i stål' ],
			'less'    => [ 'Portafiltre i andre størrelser end 58 mm' ],
		],
		[
			'ean'     => '8017709305901',
			'price'   => 795,
			'name'    => 'Smeg kalibreret kaffetamper med silikonemåtte',
			'role'    => 'Bedst med måtte',
			'reviews' => [],
			'verdict' => 'Kalibreret tamper i rustfrit stål på 51 mm med håndtag i aluminium og en blød silikonemåtte med i købet.',
			'why'     => <<<'HTML'
<p>Smegs tamper er kalibreret, så den hjælper dig med at presse kaffen ensartet. Selve foden er i rustfrit stål med en diameter på 51 mm, og det ergonomiske håndtag i aluminium er formet, så det ligger godt i hånden, når du trykker til.</p>
<p>I sættet følger en formstøbt silikonemåtte, som portafilteret kan hvile på, mens du presser. Den skåner både bordpladen og portafilteret, og du slipper for at købe en måtte for sig. Det er et godt valg til dig, der har en maskine med et portafilter på 51 mm og gerne vil have et samlet sæt.</p>
HTML,
			'good'    => [ 'Portafiltre på 51 mm', 'Dig, der vil have måtten med fra start' ],
			'less'    => [ 'Andre portafiltermål' ],
		],
		[
			'ean'     => '9355973128642',
			'price'   => 850,
			'name'    => 'Sage Force Gauge tamper 58 mm, valnød',
			'role'    => 'Bedst med trykmåler',
			'reviews' => [],
			'verdict' => 'Tamper på 58 mm med indbygget trykmåler og greb i valnød, så du kan presse kaffen ens fra kop til kop.',
			'why'     => <<<'HTML'
<p>Det sværeste ved at tampe er at gøre det på samme måde hver gang. Sages Force Gauge tamper hjælper med netop det: Trykmåleren viser dig, hvor hårdt du presser, så du ikke skal gætte dig frem. Når trykket er det samme fra morgen til morgen, bliver det langt nemmere at se, om det er kværnen eller dosen, der skal justeres.</p>
<p>Foden er på 58 mm, som passer til mange større espressomaskiner, og grebet er i valnød, som ligger godt i hånden. Den er et godt valg til dig, der er ved at lære espressohåndværket, eller som vil have mere styr på et af de trin, der påvirker smagen mest.</p>
HTML,
			'good'    => [ 'Maskiner med portafilter på 58 mm', 'Dig, der vil ramme samme tryk hver gang' ],
			'less'    => [ 'Mindre portafiltre', 'Dig, der helst vil mærke trykket selv' ],
		],
		[
			'ean'     => '8010072250410',
			'eans'    => [ '8010072250410', '8010072250403' ],
			'price'   => 499,
			'name'    => 'La Pavoni tamper',
			'role'    => 'Designvalget',
			'reviews' => [],
			'verdict' => 'Tamper i rustfrit stål med et moderne udtryk fra La Pavoni – til dig, der vil have værktøjet til at se godt ud.',
			'why'     => <<<'HTML'
<p>La Pavoni er et kendt navn i espressoverdenen, og deres tamper er lavet til dig, der gerne vil have, at redskaberne ved maskinen passer til resten af køkkenet. Den er lavet i rustfrit stål og har et moderne design, så den kan få lov at stå fremme i stedet for at gemme sig i en skuffe.</p>
<p>Størrelsen fremgår ikke af produktnavnet, så tjek målet på produktsiden og sammenlign med den indvendige diameter i din filterkurv, før du bestiller. Har du en maskine fra La Pavoni, er det oplagt at starte her, men en tamper kan bruges til ethvert portafilter, hvor målet passer.</p>
HTML,
			'good'    => [ 'Dig, der vil have et redskab, der kan stå fremme', 'Ejere af en La Pavoni-maskine' ],
			'less'    => [ 'Dig, der ikke vil tjekke målet selv' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige tamper</h2>
<p>En tamper ser enkel ud, men den skal passe præcist til din maskine for at gøre en forskel. Det vigtigste er størrelsen, derefter kommer greb, vægt og eventuelle hjælpemidler som trykmåler eller fordeler. Se alle <a href="/baristaudstyr/tamper/">tampere</a> med aktuelle priser.</p>
<h3>Find den rigtige størrelse</h3>
<p>Tamperen skal passe til den indvendige diameter i din filterkurv. Er den for lille, bliver kaffen langs kanten ikke presset, og vandet løber den vej. Er den for stor, kan den slet ikke komme ned i kurven. Tjek målet i manualen eller på producentens side – de mest almindelige størrelser er 49, 51, 53, 54 og 58 mm. Er du i tvivl, så mål kurvens indvendige diameter med en lineal eller skydelære.</p>
<h3>Trykmåler, kalibrering eller klassisk</h3>
<p>En klassisk tamper kræver, at du selv mærker, hvor hårdt du presser. Det kan sagtens læres, men det tager tid. En tamper med trykmåler eller kalibrering hjælper dig med at presse ens hver gang, og det gør det nemmere at finde ud af, om det er kværnen eller dosen, der skal justeres, når espressoen løber for hurtigt eller for langsomt.</p>
<h3>Fordel kaffen, før du tamper</h3>
<p>Selv den bedste tamper kan ikke rette op på kaffe, der ligger i en bunke i den ene side af kurven. Bank portafilteret let, eller brug et fordelingsredskab, så kaffen ligger jævnt. Se udvalget af <a href="/baristaudstyr/wdt-og-dosering/">WDT og dosering</a>, hvis du vil have mere styr på det trin.</p>
<h3>Sådan tamper du</h3>
<p>Læg portafilteret på en kant eller en tampermåtte, så det står stabilt. Hold tamperen som et dørhåndtag med albuen lige over, og pres lige ned. Det er vigtigere at presse plant og ens hver gang end at presse meget hårdt. Drej gerne tamperen let til sidst for at glatte overfladen, og løft den lige op igen.</p>
<h3>Resten af baristaudstyret</h3>
<p>En tamper er kun ét led i kæden. Friskmalet kaffe fra en god kværn og en præcis dosis betyder lige så meget. Se vores guides til den bedste <a href="/elektrisk-kaffekvaern/">elektriske kaffekværn</a> og <a href="/kaffevaegt/">kaffevægt</a>. Mangler du stadig maskinen, kan du starte med vores guide til <a href="/semiautomatisk-espressomaskine/">semiautomatiske espressomaskiner</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilken størrelse tamper skal jeg bruge?', 'Tamperen skal passe til den indvendige diameter i din filterkurv. Tjek manualen til din espressomaskine, eller mål kurven. Mange Sage-maskiner bruger 54 mm, mens større maskiner ofte bruger 58 mm.' ],
		[ 'Hvor hårdt skal man trykke med en tamper?', 'Det vigtigste er at presse lige ned og ens hver gang, ikke at presse så hårdt som muligt. En tamper med trykmåler kan hjælpe dig med at ramme det samme tryk fra kop til kop.' ],
		[ 'Gør en bedre tamper virkelig en forskel?', 'Ja, især hvis du bruger den plastiktamper, der fulgte med maskinen. En tung tamper, der passer præcist i kurven, giver en mere jævn kaffepuck og dermed en mere ensartet espresso.' ],
		[ 'Har jeg brug for en tampermåtte?', 'Den er ikke nødvendig, men en måtte skåner bordpladen og portafilteret og får portafilteret til at stå stabilt, mens du tamper. Nogle tampere leveres med en måtte i sættet.' ],
		[ 'Hvordan gør man en tamper ren?', 'Tør foden af efter brug, og skyl den i varmt vand ved behov. Et greb i træ har bedst af at blive tørret af frem for at ligge i vand.' ],
	],
];
