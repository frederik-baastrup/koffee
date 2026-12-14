<?php
/**
 * Omskrevet fra det gamle koffee.dk (/espressokopper/). Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'espressokopper',
	'date'     => '2021-10-08 10:00:00',
	'keyword'  => 'espressokopper',
	'title'    => 'Espressokopper: Vores bud på de 5 bedste',
	'excerpt'  => 'Den rigtige espressokop holder på varmen og cremaen og gør den lille kop til en oplevelse. Her er vores bud på de 5 bedste espressokopper fra de butikker, vi samarbejder med – i porcelæn, stentøj, keramik og glas.',
	'more_cat' => 'espressokopper',
	'intro'    => <<<'HTML'
<p>En espresso er lille, og netop derfor betyder koppen meget. En tynd, kold kop stjæler varmen fra de få centiliter kaffe på få sekunder, mens en kop med tykt gods holder espressoen varm, til du har nydt den sidste slurk. Formen spiller også ind: Den rette kop samler cremaen og duften, så du får mere ud af kaffen.</p>
<p>Her er vores bud på de 5 bedste espressokopper fra de butikker, vi samarbejder med. Der er en tidløs designklassiker, dobbeltvæggede glas, dansk keramik, et farverigt sæt med underkop og et budgetvalg i håndlavet stentøj. Nederst kan du læse, hvad du skal kigge efter.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '6411923690508',
			'eans'    => [ '6411923690508', '6411923690515', '6411923690522' ],
			'price'   => 97,
			'name'    => 'Iittala Teema espressokop 10 cl',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Tidløs espressokop på 10 cl fra Iittalas Teema-serie, tegnet af Kaj Franck med fokus på funktion.',
			'why'     => <<<'HTML'
<p>Teema er en af de serier, der aldrig rigtig går af mode. Kaj Franck gav den et enkelt og afdæmpet formsprog, hvor intet er med for pyntens skyld, og espressokoppen følger samme linje. Det gør den nem at sætte på bordet ved siden af næsten ethvert andet service.</p>
<p>Med 10 cl er der god plads til både en enkelt og en dobbelt espresso, uden at koppen bliver så stor, at kaffen forsvinder i bunden. Fordi den sælges enkeltvis, kan du købe præcis det antal, du har brug for, og supplere senere.</p>
<p>Varm koppen med varmt vand eller på espressomaskinens kopvarmer, før du brygger, så holder espressoen bedre på varmen. Teema-serien har også krus, hvis du vil have mere i samme stil.</p>
HTML,
			'good'    => [ 'Dig, der vil have en tidløs kop', 'Både enkelt og dobbelt espresso', 'Et service, der kan bygges op' ],
			'less'    => [ 'Dig, der vil have underkop med i købet' ],
		],
		[
			'ean'     => '0727015831640',
			'price'   => 188,
			'name'    => 'Bodum Bistro dobbeltvægget espressoglas med hank, 2 stk.',
			'role'    => 'Bedste glas',
			'reviews' => [],
			'verdict' => 'Dobbeltvæggede espressoglas med hank, der holder kaffen varm og lader dig se cremaen.',
			'why'     => <<<'HTML'
<p>Bodum Bistro er valget, hvis du gerne vil kunne se din espresso. Glasset er gennemsigtigt, så lagene af kaffe og crema står tydeligt frem – det gør sig især godt, når du laver en cortado eller macchiato og vil se mælken blande sig med kaffen.</p>
<p>Den dobbelte væg er mere end pynt. Luftlaget mellem de to lag glas holder på espressoens varme og gør, at du ikke brænder fingrene på ydersiden. Hanken giver et ekstra sikkert greb, hvilket er rart på en lille kop med varmt indhold.</p>
<p>Glassene tåler opvaskemaskine, så de kan bruges hver dag uden ekstra besvær. Du får to i pakken, så der er en til dig og en til en gæst.</p>
HTML,
			'good'    => [ 'Dig, der vil se cremaen', 'Cortado og macchiato', 'Daglig brug og opvaskemaskine' ],
			'less'    => [ 'Børnefamilier med travle hænder' ],
		],
		[
			'ean'     => '5703779180106',
			'price'   => 89,
			'name'    => 'Kähler Hammershøi espressokop hvid',
			'role'    => 'Bedste danske design',
			'reviews' => [],
			'verdict' => 'Espressokop i keramik fra Kählers Hammershøi-serie – fås i mange farver.',
			'why'     => <<<'HTML'
<p>Kähler Hammershøi er en klassiker på mange danske borde, og espressokoppen er et oplagt sted at starte. Den er lavet af keramik og har seriens rolige, klassiske udtryk, så den føles hjemme både til hverdag og fest.</p>
<p>Fordelen ved at vælge en kop fra en stor serie er, at du kan bygge videre. Koppen findes i mange farver, og du kan kombinere den med resten af Hammershøi-serien, så espressokopperne matcher krus, tallerkener og skåle.</p>
<p>Den hvide udgave er nem at blande med andet service og giver espressoens mørke farve en flot kontrast. Har du allerede Hammershøi derhjemme, er det et oplagt valg.</p>
HTML,
			'good'    => [ 'Dig, der har Hammershøi i forvejen', 'Et sammenhængende service', 'Dansk design' ],
			'less'    => [ 'Dig, der vil have underkop med i købet' ],
		],
		[
			'ean'     => '6411255076346',
			'price'   => 145,
			'name'    => 'Marimekko Unikko espressokop med underkop',
			'role'    => 'Bedst med underkop',
			'reviews' => [],
			'verdict' => 'Espressokop på 0,5 dl med tilhørende underkop og Marimekkos ikoniske sort-hvide blomstermotiv.',
			'why'     => <<<'HTML'
<p>Marimekko Unikko er espressokoppen til dig, der vil have lidt personlighed på bordet. Det velkendte blomstermotiv i sort og hvidt giver kaffepausen et grafisk og moderne udtryk, uden at det bliver for meget.</p>
<p>Koppen kommer med underkop. Det er rart, når du serverer for gæster, fordi der er plads til en teske, et stykke sukker eller en lille småkage ved siden af koppen. Det gør også, at kaffen ser færdig og indbydende ud, når du sætter den på bordet.</p>
<p>Koppen rummer 0,5 dl og har en kompakt størrelse, der passer til en klassisk espresso. Den fås også i rød, hvid og blå, hvis du vil have mere farve.</p>
HTML,
			'good'    => [ 'Dig, der serverer for gæster', 'Et farverigt eller grafisk udtryk', 'En gave til kaffeelskeren' ],
			'less'    => [ 'Dig, der vil have et helt neutralt service' ],
		],
		[
			'ean'     => '5606739950750',
			'price'   => 64,
			'name'    => 'Costa Nova Grespresso espressokop hvid',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Håndlavet espressokop i stentøj fra Portugal, der tåler både opvaskemaskine og mikroovn.',
			'why'     => <<<'HTML'
<p>Costa Nova Grespresso er et godt valg, hvis du vil have et helt sæt espressokopper uden at bruge mange penge. Koppen er håndlavet i Portugal af stentøj, og den hvide glasur er holdbar. Det gør den egnet til daglig brug.</p>
<p>Den tåler både opvaskemaskine og mikroovn, så den kræver ikke særlig omsorg. Det er praktisk, når kopperne bruges flere gange om dagen.</p>
<p>Grespresso-serien er inspireret af havets bølger og fås i mange farver, så du kan blande farverne eller købe dem ens. Serien har også krus og lattekrus, hvis du vil have det hele til at passe sammen. Koppen fås hos flere af vores butikker.</p>
HTML,
			'good'    => [ 'Det lille budget', 'Daglig brug og opvaskemaskine', 'Dig, der vil blande farver' ],
			'less'    => [ 'Dig, der vil have underkop med' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du de rigtige espressokopper</h2>
<p>En god espressokop skal holde på varmen, have den rigtige størrelse og ligge godt i hånden. Resten handler om smag og stil. Se alle <a href="/kopper-termo/espressokopper/">espressokopper</a> med aktuelle priser.</p>
<h3>Størrelse</h3>
<p>En enkelt espresso fylder omkring 30 ml og en dobbelt omkring det dobbelte. Derfor er de fleste espressokopper små, ofte mellem 5 og 10 cl. Laver du mest dobbelte shots, så vælg en kop i den store ende. Drikker du cappuccino eller latte, skal du bruge større kopper – se <a href="/kopper-termo/cappuccinokopper/">cappuccino- og lattekopper</a>.</p>
<h3>Materiale</h3>
<p><b>Porcelæn</b> er den klassiske barkop. Tykt gods holder bedst på varmen. <b>Stentøj og keramik</b> har et mere rustikt og hjemligt udtryk og findes i mange farver. <b>Glas</b> viser cremaen frem, og dobbeltvæggede glas isolerer, så du ikke brænder fingrene.</p>
<h3>Form</h3>
<p>En kop, der er rund indvendigt og smallere foroven, samler cremaen og duften. Brede, lave kopper får espressoen til at køle hurtigere af. Tjek også hanken: Den skal være stor nok til, at du kan holde koppen sikkert.</p>
<h3>Varm koppen op</h3>
<p>Det enkleste trick til en bedre espresso er en varm kop. Stil kopperne på espressomaskinens kopvarmer, eller skyl dem med varmt vand, lige før du brygger. Så stjæler koppen ikke varmen fra kaffen.</p>
<h3>Udstyret til espressoen</h3>
<p>Kopperne er kun halvdelen. Mangler du maskinen, så se vores guides til <a href="/espressomaskine-med-kvaern/">espressomaskine med kværn</a>, <a href="/semiautomatisk-espressomaskine/">semiautomatisk espressomaskine</a> og <a href="/manuel-espressomaskine/">manuel espressomaskine</a>. Brygger du på komfuret, så læs om <a href="/espressokande/">espressokande</a>. Og til cappuccino og cortado skal du bruge en <a href="/bedste-maelkeskummer/">mælkeskummer</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvor stor er en espressokop?', 'De fleste espressokopper rummer mellem 5 og 10 cl. En enkelt espresso fylder kun en del af koppen, så der er plads til cremaen.' ],
		[ 'Hvorfor er espressokopper så tykke?', 'Tykt gods holder på varmen. Når koppen er forvarmet, holder den espressoen varm længere, så smagen ikke ændrer sig, mens du drikker.' ],
		[ 'Er dobbeltvæggede glas gode til espresso?', 'Ja. Luften mellem de to lag isolerer, så espressoen holder varmen, og glasset ikke bliver varmt at holde om. Samtidig kan du se cremaen.' ],
		[ 'Hvor meget koffein er der i en espresso?', 'En espresso har mindre koffein end en stor kop filterkaffe, fordi mængden er lille. Læs mere i vores artikel om, hvor meget koffein der er i en kop kaffe.' ],
	],
];
