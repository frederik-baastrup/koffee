<?php
/**
 * Ny købsguide (30. nov. 2026). Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-roerstrand-krus',
	'date'     => '2026-11-30 12:00:00',
	'keyword'  => 'Rörstrand krus',
	'title'    => 'Rörstrand krus: Vores bud på de 5 bedste',
	'excerpt'  => 'Swedish Grace, Fugl og Höganäs: Rörstrand har krus i mange stilarter. Her er vores bud på de 5 bedste Rörstrand krus fra de butikker, vi samarbejder med.',
	'more_cat' => 'kaffekrus',
	'intro'    => <<<'HTML'
<p>Rörstrand er en af Sveriges ældste porcelænsfabrikker, og kruserne er blevet hverdagsklassikere på begge sider af Øresund. Udvalget spænder fra den enkle Swedish Grace til håndmalede motiver, stentøj og store kopper til suppe og te. Det gør det let at finde noget, du kan lide, men svært at vælge ét.</p>
<p>Her er vores bud på de 5 bedste Rörstrand krus. Du får to størrelser af Swedish Grace, et festligt Fugl-krus, et jordnært stentøjskrus fra Höganäs Keramik og en stor model på 1 liter. Vi fortæller, hvem hver især passer til, og hvad du skal være opmærksom på, når du vælger motiv og størrelse.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7320061191169',
			'price'   => 89,
			'name'    => 'Rörstrand Swedish Grace krus 30 cl, hvid',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Klassisk Swedish Grace-krus i hvid med simpelt mønster, designet af Louise Adelborg i 1930.',
			'why'     => <<<'HTML'
<p>Swedish Grace blev tegnet af Louise Adelborg i 1930 og er siden blevet en yndet serie i Sverige. Kruset har et simpelt og klassisk mønster, som passer til næsten alt andet på bordet, og den hvide farve gør det nemt at kombinere med både ældre og nyere service.</p>
<p>30 cl er en tilpas størrelse til en normal kop kaffe eller te. Prisen er lav, så det er en nem måde at komme i gang med Rörstrand. Du kan senere bygge videre med flere farver og størrelser fra samme serie.</p>
HTML,
			'good'    => [ 'Første Rörstrand-krus', 'Hverdagskaffe og te' ],
			'less'    => [ 'Dig, der vil have meget stor kop' ],
		],
		[
			'ean'     => '7320062024350',
			'price'   => 129,
			'name'    => 'Rörstrand Swedish Grace krus 50 cl, hvid',
			'role'    => 'Til den store kop',
			'reviews' => [],
			'verdict' => 'Samme enkle Swedish Grace-krus i en større udgave på 50 cl, der tåler opvaskemaskine.',
			'why'     => <<<'HTML'
<p>Hvis 30 cl ikke er nok, er 50 cl-udgaven svaret. Den har samme simple, klassiske mønster og stammer fra serien, Louise Adelborg tegnede i 1930, men giver langt mere plads til en stor kop kaffe, te eller kakao.</p>
<p>Kruset tåler opvaskemaskine, hvilket gør det praktisk til hverdagsbrug. Det er et godt valg til dig, der drikker store portioner, eller som gerne vil have et krus til både kaffe og morgengrød.</p>
HTML,
			'good'    => [ 'Store kopper kaffe og te', 'Daglig brug i opvaskemaskinen' ],
			'less'    => [ 'Dig, der vil have et lille krus' ],
		],
		[
			'ean'     => '7320062105639',
			'price'   => 163,
			'name'    => 'Rörstrand Fugl Jubilee krus 30 cl',
			'role'    => 'Den håndmalede stemning',
			'reviews' => [],
			'verdict' => 'Krus på 30 cl med varm, håndmalet fornemmelse, en del af Rörstrands 300-års jubilæumsserie.',
			'why'     => <<<'HTML'
<p>Fugl er den romantiske side af Rörstrand. Kruset på 30 cl har en varm, håndmalet fornemmelse og passer til morgenkaffen eller en rolig kop te om eftermiddagen. Det er en del af Rörstrands 300-års jubilæumsserie og har en klassisk dekoration i tidløs form.</p>
<p>Det er et af de dyrere i guiden, men også det mest dekorative. Det hører hjemme på et pænt dækket bord og er en god gaveidé til dem, der sætter pris på små detaljer.</p>
HTML,
			'good'    => [ 'Gave og pænt dækket bord', 'Dig, der elsker motiver' ],
			'less'    => [ 'Dig, der vil have det mest enkle udtryk' ],
		],
		[
			'ean'     => '7320062103789',
			'price'   => 111,
			'name'    => 'Rörstrand Höganäs Keramik Daga krus 30 cl, sand',
			'role'    => 'Det jordnære',
			'reviews' => [],
			'verdict' => 'Minimalistisk stentøjskrus på 30 cl i en mættet sandfarve fra Höganäs Keramik.',
			'why'     => <<<'HTML'
<p>Daga-serien er et elegant og minimalistisk bud fra Höganäs Keramik. Kruset er fremstillet af robust stentøj og rummer 30 cl. Farverne er mættede, og sand giver et varmt og jordnært udtryk, som passer godt til et naturpræget køkken.</p>
<p>Serien findes i tre farver, så du kan blande flere på bordet. Det er et godt valg til dig, der foretrækker et håndlavet udtryk frem for det klassiske hvide porcelæn.</p>
HTML,
			'good'    => [ 'Naturpræget og moderne indretning', 'Dig, der kan lide stentøj' ],
			'less'    => [ 'Dig, der leder efter klassisk hvidt porcelæn' ],
		],
		[
			'ean'     => '7320062103734',
			'price'   => 259,
			'name'    => 'Rörstrand Höganäs krus 1 liter, stentøj, hvid',
			'role'    => 'Den store til suppe og te',
			'reviews' => [],
			'verdict' => 'Stort stentøjskrus på 1 liter med hank, der ligger godt i hånden, til te, suppe og andre varme drikke.',
			'why'     => <<<'HTML'
<p>Det store krus på 1 liter er til dig, der gerne vil have en stor kop te, suppe eller anden varm drik uden at skulle rejse dig for at fylde op. Det er lavet af stentøj af høj kvalitet, og hanken ligger godt i hånden.</p>
<p>Den store størrelse gør det til et anderledes valg, og kruset kan også bruges til andet end drikkevarer. Det er det dyreste i guiden, men også det mest brugbare til en kold vinteraften.</p>
HTML,
			'good'    => [ 'Te og suppe', 'Dig, der vil undgå at fylde op' ],
			'less'    => [ 'Dig, der drikker lidt ad gangen' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du Rörstrand krus</h2>
<p>Rörstrand dækker mange stilarter. Tænk over, hvor kruset skal bruges, og hvad der skal passe sammen. Se alle <a href="/kopper-termo/kaffekrus/">kaffekrus</a> fra butikkerne.</p>
<h3>Serie og stil</h3>
<p>Swedish Grace er enkel og klassisk. Fugl og Mon Amie er mere dekorative. Ostindia er inspireret af et stykke østindisk porcelænsskår, der blev reddet fra et forlist skib. Höganäs Keramik er stentøj med et jordnært udtryk. Det er praktisk at vælge én serie som grundlag og tilføje andre efter behov.</p>
<h3>Størrelse</h3>
<p>30 cl svarer til en almindelig kop kaffe. 50 cl er til dig, der vil have mere i kruset, og 1 liter er til store portioner te eller suppe. Til espresso og kort kaffe er <a href="/espressokopper/">espressokopper</a> en bedre pasform.</p>
<h3>Porcelæn eller stentøj</h3>
<p>Porcelæn er fint og tyndt og giver et klassisk udtryk. Stentøj er tykkere og har et mere jordnært, robust udtryk. Begge dele kan bruges til daglig, men tjek altid opvaskeanvisningen på det enkelte krus. Se også vores guides til <a href="/bedste-kaffekrus/">kaffekrus</a> og <a href="/bedste-iittala-teema-krus/">Iittala Teema krus</a>.</p>
<h2>Rörstrand som gave</h2>
<p>Et Rörstrand-krus er en pæn og nem gave. Swedish Grace er et trygt valg, og Fugl er det oplagte, hvis modtageren holder af mønstre. Vil du give et lille sæt, kan du vælge to krus i forskellige farver fra samme serie, eller et krus med tilhørende underkop. Sammenlign gerne med <a href="/bedste-aida-raw-krus/">Aida Raw krus</a>, hvis du er i tvivl om stil.</p>
HTML,
	'faq'      => [
		[ 'Hvilket Rörstrand krus er bedst?', 'Swedish Grace i hvid, 30 cl er det bedste udgangspunkt, fordi det er klassisk, billigt og passer til andre serier. Vil du have mere dekoration, så vælg Fugl.' ],
		[ 'Hvem har designet Swedish Grace?', 'Swedish Grace er designet af Louise Adelborg og stammer fra 1930. Serien er siden blevet meget populær i Sverige.' ],
		[ 'Kan Rörstrand krus tåle opvaskemaskine?', 'Swedish Grace-kruset på 50 cl beskrives som opvaskemaskineegnet. Tjek altid beskrivelsen af det enkelte krus.' ],
		[ 'Hvor stort er et Rörstrand krus?', 'Der findes krus på 30 cl, 34 cl, 40 cl og 50 cl, samt et stort krus på 1 liter. Størrelsen afhænger af serien.' ],
		[ 'Hvad er Rörstrand Fugl?', 'Fugl er en dekorationsserie med fugle, der har en håndmalet fornemmelse. Jubilee-kruset er en del af Rörstrands 300-års jubilæumsserie.' ],
		[ 'Hvad er Höganäs Keramik?', 'Höganäs Keramik er en serie med stentøj, som Rörstrand sælger. Daga-serien fås i tre mættede farver og har et enkelt, minimalistisk design.' ],
		[ 'Hvad er forskellen på porcelæn og stentøj?', 'Porcelæn er normalt finere og tyndere, mens stentøj er tykkere og mere robust. Begge kan bruges til kaffe og te.' ],
		[ 'Er Rörstrand krus en god gave?', 'Ja, det er et pænt og brugbart valg. Et enkelt Swedish Grace eller Fugl er en passende lille gave, og et sæt på to er en hyggelig gave til par.' ],
		[ 'Hvad er Ostindia-serien fra Rörstrand?', 'Ostindia er skabt ud fra et stykke østindisk porcelænsskår, der blev reddet sammen med noget af lasten fra et skib. Den findes bl.a. som krus og med underkop.' ],
	],
];
