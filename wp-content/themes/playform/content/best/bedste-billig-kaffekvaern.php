<?php
/**
 * Ny købsguide (30. nov. 2026): billig kaffekværn. Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-billig-kaffekvaern',
	'date'     => '2026-11-30 12:00:00',
	'keyword'  => 'billig kaffekværn',
	'title'    => 'Billig kaffekværn: Vores bud på de 5 bedste',
	'excerpt'  => 'Friskmalet kaffe behøver ikke koste en formue. Her er vores bud på de 5 bedste billige kaffekværne fra de butikker, vi samarbejder med – fra den enkle kniv-kværn til modeller med mange indstillinger.',
	'more_cat' => 'kaffekvaerne',
	'intro'    => <<<'HTML'
<p>En billig kaffekværn kan gøre mere for din kaffe, end du tror. Kaffebønner mister aroma kort efter, at de er malet, så selv en enkel kværn giver mere duft og smag end en pose færdigmalet kaffe. Spørgsmålet er bare, hvad du får for pengene, og hvad du skal være opmærksom på, når budgettet er lille.</p>
<p>Her er vores bud på de 5 bedste billige kaffekværne fra de butikker, vi samarbejder med. Alle er valgt, så du kan holde dig under 1.000 kr. Listen rummer en prisvenlig kværn til filterkaffe, en model med mange indstillinger, en kværn med koniske kværnblade, en med keramisk kværn og en kompakt kværn, du kan tage med. Nederst får du vores råd til, hvad du skal kigge efter.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7044876023001',
			'price'   => 893,
			'name'    => 'Wilfa CG3B-125 Zense',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Elektrisk kaffekværn med 30 indstillinger, så du kan gå fra fin espresso til grov formaling.',
			'why'     => <<<'HTML'
<p>Wilfa Zense er kværnen til dig, der vil have fuld kontrol over formalingen, uden at betale for en dyr model. Med hele 30 indstillinger kan du justere fra fint til groft malet, og det gør den anvendelig til alt fra espresso og pour-over til filterkaffe.</p>
<p>Mange billige kværne har kun få trin, og så ender du let med at gætte. Her kan du finjustere i små skridt og lære, hvordan formalingen påvirker smagen. Den ligger i den øvre del af budgettet, men giver til gengæld mest for pengene, hvis du bruger flere bryggemetoder.</p>
HTML,
			'good'    => [ 'Dig, der brygger på flere måder', 'Dig, der vil finjustere formalingen' ],
			'less'    => [ 'Dig, der kun vil bruge et par hundrede kroner' ],
		],
		[
			'ean'     => '4016432426437',
			'price'   => 899,
			'name'    => 'Gastroback Design Digital kaffekværn',
			'role'    => 'Bedst til jævn formaling',
			'reviews' => [],
			'verdict' => 'Digital kaffekværn med keglekværn i rustfrit stål og 31 indstillinger fra grov til helt fin formaling.',
			'why'     => <<<'HTML'
<p>Gastroback Design Digital maler bønnerne med en keglekværn i rustfrit stål i stedet for en roterende kniv. En keglekværn maler bønnerne mellem to flader, og det giver mere ensartede korn end en kniv, der hakker løs. Netop den ensartethed gør det lettere at få samme smag i koppen fra dag til dag.</p>
<p>Med 31 indstillinger kan du gå fra grov formaling til stempelkanden og helt ned til fint pulver. Den ligger tæt på loftet i denne guide, så den passer til dig, der hellere vil betale lidt mere én gang end at skifte kværnen ud, når kaffeinteressen vokser.</p>
HTML,
			'good'    => [ 'Dig, der vil have kværnblade i stedet for kniv', 'Dig, der skifter mellem bryggemetoder' ],
			'less'    => [ 'Dig, der vil holde prisen helt nede' ],
		],
		[
			'ean'     => '4006664163309',
			'price'   => 529,
			'name'    => 'Gefu kaffekværn med keramisk kværn',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Kaffekværn med keramisk kværn og 11 justeringer af malingsgraden.',
			'why'     => <<<'HTML'
<p>Gefu-kværnen har en keramisk kværn og hele 11 forskellige justeringer af malingsgraden. Det giver dig mulighed for at male til flere bryggemetoder uden at skulle købe flere kværne. Friskmalet kaffe er noget andet end færdigmalet, og det mærker du på duften.</p>
<p>Den er et godt kompromis mellem de helt billige kværne og de store modeller. Du får et solidt valg af indstillinger til en pris, der stadig er overkommelig, og kværnen er ikke for avanceret for en begynder.</p>
HTML,
			'good'    => [ 'Dig, der vil have mange indstillinger til en lav pris', 'Begyndere med friskmalet kaffe' ],
			'less'    => [ 'Dig, der vil have en elektrisk kværn med timer' ],
		],
		[
			'ean'     => '4977642708587',
			'price'   => 419,
			'name'    => 'Hario Smart G',
			'role'    => 'Til dig, der tager kaffen med',
			'reviews' => [],
			'verdict' => 'Kompakt kaffekværn fra Hario, lavet til situationer, hvor friskmalet kaffe skal med.',
			'why'     => <<<'HTML'
<p>Hario Smart G er bygget til de øjeblikke, hvor du vil have duften af friskkværnede bønner med dig, hvad enten det er i teltet, på kontoret eller i sommerhuset. Kompakt form og høj kvalitet er det, den er lavet til.</p>
<p>Hario er et kendt navn blandt kaffefolk, og kværnen er et godt valg som ekstra kværn til rejser eller som første kværn, hvis du ikke har brug for at male til hele kander. Den passer til dig, der brygger en eller to kopper ad gangen.</p>
HTML,
			'good'    => [ 'Rejser og sommerhus', 'Små mængder kaffe' ],
			'less'    => [ 'Dig, der brygger store kander hver dag' ],
		],
		[
			'ean'     => '3016661147432',
			'price'   => 165,
			'name'    => 'OBH Easy Grind',
			'role'    => 'Billigste valg',
			'reviews' => [],
			'verdict' => 'Kompakt elektrisk kværn med knive i rustfrit stål til filter- og stempelkaffe.',
			'why'     => <<<'HTML'
<p>OBH Easy Grind er et af de billigste måder at komme i gang med friskmalet kaffe. Den kompakte kværn maler hurtigt og effektivt til filter- eller stempelkaffe, og knivene er lavet i rustfrit stål.</p>
<p>Det er en enkel kværn med få funktioner, så den passer bedst, hvis du vil afprøve friskkværnede bønner uden at bruge mange penge. Den er ikke bygget til meget fin espresso, men til filter og stempelkande gør den arbejdet. Den kan også male hørfrø, hvis du har brug for det.</p>
HTML,
			'good'    => [ 'Det laveste budget', 'Filterkaffe og stempelkande' ],
			'less'    => [ 'Espresso og krævende formaling' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan finder du den bedste billige kaffekværn</h2>
<p>Den bedste billige kaffekværn er den, der passer til din bryggemetode. Brygger du kun filterkaffe, kan en enkel kværn være nok. Vil du også lave espresso, skal du have flere indstillinger. Se alle <a href="/kaffekvaerne/">kaffekværne</a> med aktuelle priser.</p>
<h2>Kniv eller kværnblade</h2>
<p>De billigste kværne har en roterende kniv, der hakker bønnerne. Det er hurtigt og billigt, men kornene bliver ujævne. Kværne med koniske eller keramiske kværnblade maler mere ensartet og giver en mere forudsigelig kop. Læs mere i vores guide til den bedste <a href="/elektrisk-kaffekvaern/">elektriske kaffekværn</a> og den bedste <a href="/bedste-kaffekvaern/">kaffekværn</a>.</p>
<h2>Elektrisk eller manuel</h2>
<p>En elektrisk kværn er hurtig og nem, mens en manuel kværn er stille, kompakt og kan tages med. Billige manuelle kværne giver ofte mere kvalitet pr. krone end billige elektriske. Se vores guide til den bedste <a href="/manuel-kaffekvaern/">manuelle kaffekværn</a>.</p>
<h2>Antal indstillinger</h2>
<p>Jo flere indstillinger, desto nemmere er det at ramme den rigtige formaling. Til espresso har du brug for mange små trin, mens filter og stempelkande er mere tilgivende. Overvejer du at gå videre til espresso senere, så se <a href="/kaffekvaerne/espressokvaern/">espressokværne</a>.</p>
<h2>Pleje og opbevaring</h2>
<p>Børst kværnen ren jævnligt, så kaffeolier ikke bliver harske. Opbevar bønnerne lufttæt i en <a href="/baristaudstyr/kaffedaase/">kaffedåse</a>, og køb friske <a href="/kaffe/hele-kaffeboenner/">hele bønner</a> i mindre portioner.</p>
HTML,
	'faq'      => [
		[ 'Hvilken billig kaffekværn er bedst?', 'Wilfa Zense er vores bedste samlede valg blandt de billige kaffekværne, fordi den har 30 indstillinger. Vil du spare mere, er OBH Easy Grind en enkel kværn til filterkaffe.' ],
		[ 'Kan man få en god kaffekværn under 1000 kr?', 'Ja. Under 1.000 kr findes der både elektriske kværne med koniske eller keramiske kværnblade og kompakte kværne til rejser. De er gode nok til filterkaffe og stempelkande.' ],
		[ 'Er en billig kaffekværn bedre end færdigmalet kaffe?', 'Ja, som regel. Friskmalede bønner har mere duft og smag, fordi aromaen forsvinder hurtigt efter formaling. Selv en enkel kværn løfter kaffen.' ],
		[ 'Hvad er forskellen på knive og kværnblade?', 'Knive hakker bønnerne ujævnt, mens kværnblade maler dem mellem to flader i fast afstand. Det giver en mere ensartet formaling og en mere jævn smag.' ],
		[ 'Kan en billig kaffekværn male til espresso?', 'Kun hvis den kan male meget fint og har mange indstillinger. De billigste kværne er bedst til filter og stempelkande. Vil du lave espresso, så vælg en model med mange trin.' ],
		[ 'Er en manuel kaffekværn billigere end en elektrisk?', 'Ofte ja, for samme kvalitet. En manuel kværn har ikke motor, så mere af prisen går til kværnbladene. Til gengæld skal du selv dreje håndtaget.' ],
		[ 'Hvor fint skal kaffen males til filterkaffe?', 'Til filterkaffe skal kaffen være mellemfin, cirka som groft sand. Smager kaffen bitter, så mal lidt grovere. Smager den tynd, så mal lidt finere.' ],
		[ 'Hvordan gør jeg en billig kaffekværn ren?', 'Tøm den for bønner og børst kværnen ren med en tør børste. Undgå vand på kværnværket, medmindre producenten siger, at det er i orden.' ],
		[ 'Skal jeg male kaffen lige før brygning?', 'Ja, det giver mest aroma. Mal kun den mængde, du skal bruge, og opbevar resten af bønnerne lufttæt og mørkt.' ],
	],
];
