<?php
/**
 * Ny købsguide (30. nov. 2026). Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-kaffekop',
	'date'     => '2026-11-30 12:00:00',
	'keyword'  => 'kaffekop',
	'title'    => 'Kaffekop: Vores bud på de 5 bedste',
	'excerpt'  => 'En god kaffekop med underkop gør kaffestunden pænere og kaffen varmere. Her er vores bud på de 5 bedste kaffekopper i porcelæn og stentøj fra de butikker, vi samarbejder med.',
	'more_cat' => 'kaffekrus',
	'intro'    => <<<'HTML'
<p>En kaffekop er mere end bare en beholder. Formen, størrelsen og materialet afgør, hvordan kaffen føles at drikke, hvor længe den holder varmen, og hvordan bordet ser ud, når gæsterne kommer. En kop med underkop giver desuden et sted at stille koppen, og det gør kaffestunden mere elegant – også derhjemme.</p>
<p>Her er vores bud på de 5 bedste kaffekopper fra de butikker, vi samarbejder med: en prisvenlig kop med underkop i porcelæn, en rustik stentøjskop, en stabelbar kop til små skabe, en cremefarvet kop med meleret mønster og en elegant svensk klassiker. Nederst i guiden finder du råd om materiale, størrelse og valg mellem sæt og enkeltkopper.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7332481078029',
			'price'   => 87,
			'name'    => 'Ernst Kaffekop med underkop 20 cl, sand',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Porcelænskop på 20 cl med underkop og blød sandgrå farve med små prikker.',
			'why'     => <<<'HTML'
<p>Ernst-koppen er en pæn og prisvenlig kaffekop med underkop i porcelæn. Den smukke sandgrå farve med små prikker giver en blød og varm stemning, og koppen er en del af en større kaffeserie med flere dele, blandt andet tekopper, kagetallerkener, kagefade og mælkekander. Det betyder, at du kan bygge et helt kaffebord op, hvis du får lyst.</p>
<p>20 cl er en klassisk størrelse til en kop kaffe, og underkoppen gør det let at stille koppen fra sig uden spild. Prisen er lav, så den er et godt valg til at starte med eller til at have et ekstra sæt til gæster.</p>
HTML,
			'good'    => [ 'Kaffe med gæster', 'Dem, der vil bygge en serie op' ],
			'less'    => [ 'Store kaffedrikkere' ],
		],
		[
			'ean'     => '5020403147084',
			'price'   => 65,
			'name'    => 'Genware Kava stentøjskaffekop 28,5 cl, hvid',
			'role'    => 'Billigste og rustikke',
			'reviews' => [],
			'verdict' => 'Rustik stentøjskop på 28,5 cl med off-white glasur og uglasureret bund.',
			'why'     => <<<'HTML'
<p>Kava-stentøjskoppen fra Genware forener et moderne, rustikt formsprog med professionel holdbarhed. Koppen har en elegant off-white glasur, der kontrasteres af den rå, uglasurerede bund. Den er den billigste på listen og samtidig den med mest rummelighed: 28,5 cl giver plads til en stor kop kaffe eller en cappuccino.</p>
<p>Stentøj har et mere jordnært udtryk end porcelæn, og koppen passer godt til et hjem, hvor kaffen skal drikkes i hverdagen uden for meget ceremoni. Den er også et godt valg, hvis du vil have flere ens kopper, fordi prisen gør det let at købe sæt.</p>
HTML,
			'good'    => [ 'Dem, der vil have mange kopper', 'Cappuccino og latte' ],
			'less'    => [ 'Dem, der foretrækker tyndt porcelæn' ],
		],
		[
			'ean'     => '5706631209830',
			'price'   => 124,
			'name'    => 'Eva Solo Nordic Kitchen kop med underkop 20 cl',
			'role'    => 'Pladsbesparende',
			'reviews' => [],
			'verdict' => 'Stentøjskop med underkop, hvor begge dele kan stables og tåler opvaskemaskine.',
			'why'     => <<<'HTML'
<p>Eva Solo Nordic Kitchen er til dig, der gerne vil have pæne kopper, men ikke har plads til store sæt. Koppen og underkoppen er af stentøj med et rustikt udseende, og begge dele kan stables, så de fylder mindre i skuffer og skabe. Alle dele tåler opvaskemaskine, hvilket gør dem nemme at have i hverdagen.</p>
<p>Koppen rummer 20 cl, og stentøjet giver et jordnært udtryk, der passer til både moderne og rustikke køkkener. Er du i tvivl om, hvilken kop der passer til din hverdag, er denne et trygt valg.</p>
HTML,
			'good'    => [ 'Små køkkener', 'Opvaskemaskine og hverdagsbrug' ],
			'less'    => [ 'Dig, der vil have et tyndt og elegant porcelænsudtryk' ],
		],
		[
			'ean'     => '5710688197170',
			'price'   => 110,
			'name'    => 'Broste Nordic Vanilla kaffekop med underkop 15 cl',
			'role'    => 'Den rustikke med mønster',
			'reviews' => [],
			'verdict' => 'Stentøjskop på 15 cl med underkop, cremefarvet bund og meleret mønster.',
			'why'     => <<<'HTML'
<p>Nordic Vanilla fra Broste Copenhagen har et rustikt design i stentøj, der er oplagt, når du vil invitere på kaffe. Koppen har en cremefarvet bund med et smukt meleret mønster, så ingen kopper ser helt ens ud. Den kommer med underkop og passer til både en stille morgen og en hyggelig eftermiddag.</p>
<p>Med 15 cl er koppen lidt mindre end en almindelig kop, så den passer især til dig, der drikker kaffen i små portioner, eller til gæster, der får kaffe og kage. Er du til store kopper, er Kava-koppen bedre.</p>
HTML,
			'good'    => [ 'Kaffe og kage med gæster', 'Dig, der kan lide et meleret udtryk' ],
			'less'    => [ 'Dig, der drikker store kopper' ],
		],
		[
			'ean'     => '4582420981375',
			'price'   => 159,
			'name'    => 'Rörstrand Swedish Grace kaffekop med underkop 16 cl',
			'role'    => 'Luksusvalget',
			'reviews' => [],
			'verdict' => 'Elegant og tidløs kaffekop med underkop på 16 cl, med mønster inspireret af hvedeaks.',
			'why'     => <<<'HTML'
<p>Swedish Grace fra Rörstrand er den mest elegante på listen. Den tidløse kaffekop kommer med tilhørende underkop og har et mønster, der er inspireret af hvedeaks, som bølger i vinden på marken. Koppen rummer 16 cl og er et godt valg til kaffestunden, især hvis du vil have noget, der tåler at stå fremme.</p>
<p>Prisen er den højeste på listen, men det er også koppen med det mest klassiske udtryk. Den er oplagt som gave eller til dig, der gerne vil have en kop, der er pæn nok til at stå på et festbord og stadig kan bruges til en almindelig morgenkaffe.</p>
HTML,
			'good'    => [ 'Gaver og festlige lejligheder', 'Dem, der vil have et klassisk udtryk' ],
			'less'    => [ 'Dem, der vil bruge så lidt som muligt' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige kaffekop</h2>
<p>Den bedste kaffekop er den, du kan lide at holde i og drikke af, hver dag. Tænk over, hvor store portioner du drikker, hvor ofte du får gæster, og hvor meget plads du har i skabet. Til hverdagen er en kop på 20–28 cl oplagt, mens mindre kopper på 15 cl er mere elegante til selskab. Se alle <a href="/kopper-termo/kaffekrus/">kaffekrus og kopper</a> med aktuelle priser.</p>
<h3>Porcelæn eller stentøj</h3>
<p>Porcelæn er tyndt og elegant, og mange foretrækker det, fordi koppens kant føles let mod læben. Stentøj er tykkere og mere rustikt, og det holder ofte varmen en anelse længere. Begge dele er holdbare, men tjek altid, om koppen tåler opvaskemaskine og mikroovn, før du køber, så du undgår overraskelser.</p>
<h3>Størrelse</h3>
<p>Almindelig filterkaffe drikkes som regel i kopper på 20–30 cl. Cappuccino og latte kræver lidt mere, omkring 25–35 cl, mens espresso drikkes af kopper på 5–10 cl. Er du i tvivl, så vælg lidt for stor: Det er nemmere at fylde en stor kop halvt end at undvære plads til mælken. Se vores guide til <a href="/espressokopper/">espressokopper</a> til de små.</p>
<h2>Underkop eller ej</h2>
<p>En underkop giver et sted at stille koppen og skeen, tager imod dryp og får bordet til at se mere komplet ud. Til gæster er underkop næsten en selvfølge, men til hverdagen vælger mange at undvære dem for at spare opvask. Nogle underkopper kan også stables, så de fylder mindre i skabet.</p>
<h2>Sæt eller enkeltkopper</h2>
<p>Et sæt giver et ens udtryk og er nemt at købe til gaven eller til gæsterne. Enkeltkopper giver dig frihed til at blande farver og mønstre og udvide efterhånden. Mange serier sælger både sæt og enkeltdele, så du kan starte småt og bygge videre. Vil du have noget mere personligt, kan du kigge på <a href="/bedste-moomin-krus/">Moomin-krus</a> eller <a href="/bedste-marimekko-krus/">Marimekko-krus</a>.</p>
<h2>Rengøring og pleje</h2>
<p>Kaffe sætter sig som en brun film i koppen over tid. En gang imellem hjælper en blød børste og lidt natron med at fjerne belægningen. Undgå hårde svampe, der kan ridse glasuren, og lad koppen køle af, før den kommer under koldt vand. Hvis du vil have kaffen med ud af huset, er et <a href="/bedste-termokrus/">termokrus</a> mere praktisk end en kop. Og vil du have et krus uden underkop til hverdagen, kan du se vores guide til <a href="/bedste-kaffekrus/">kaffekrus</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvor stor skal en kaffekop være?', 'En almindelig kaffekop rummer 20–30 cl. Til cappuccino og latte passer 25–35 cl, mens espresso drikkes af kopper på 5–10 cl.' ],
		[ 'Hvad er forskellen på en kaffekop og et krus?', 'En kaffekop er som regel mindre og kommer ofte med underkop, mens et krus er større og bruges uden underkop. Kopper bruges mest til selskab, krus til hverdagen.' ],
		[ 'Er porcelæn eller stentøj bedst til kaffekopper?', 'Begge dele fungerer. Porcelæn er tyndt og elegant, mens stentøj er tykkere og mere rustikt. Vælg det, du bedst kan lide at holde i.' ],
		[ 'Holder en kaffekop varmen bedre med underkop?', 'En underkop gør ikke selve kaffen varmere, men den beskytter bordet og giver et sted at stille koppen. Tykkere materiale som stentøj holder ofte varmen en anelse bedre end tyndt porcelæn.' ],
		[ 'Tåler kaffekopper opvaskemaskine?', 'De fleste moderne kaffekopper gør, men tjek produktbeskrivelsen for den model, du vælger. Dekorerede og håndmalede kopper bør helst vaskes i hånden.' ],
		[ 'Kan man bruge kaffekopper i mikroovn?', 'Det afhænger af koppen. Kopper uden metallisk dekor kan ofte bruges, men læs altid producentens anvisning, før du varmer noget i mikroovnen.' ],
		[ 'Hvordan fjerner jeg kaffeaflejringer fra en kop?', 'Gnid forsigtigt med en blød børste og lidt natron, eller lad koppen stå i en opløsning af varmt vand og natron. Skyl grundigt bagefter.' ],
		[ 'Hvor mange kaffekopper skal jeg have?', 'Tænk over, hvor mange gæster du typisk har, og køb et par kopper ekstra. Mange kopper kan stables, så de fylder lidt i skabet.' ],
		[ 'Hvad skal man have under en kaffekop?', 'En underkop er det klassiske valg. Den tager imod dryp og giver plads til en ske. Til hverdagen kan en bordskåner eller en lille tallerken også gøre det.' ],
		[ 'Hvilken farve kaffekop er mest praktisk?', 'Lyse kopper viser kaffens farve og er lette at se, om de er rene. Mørke kopper skjuler misfarvning bedre, men viser kalkpletter. Vælg efter din egen smag og dit servicebord.' ],
	],
];
