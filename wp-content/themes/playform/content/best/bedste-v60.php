<?php
/**
 * Ny købsguide (15. nov. 2026). Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-v60',
	'date'     => '2026-11-15 12:00:00',
	'keyword'  => 'V60',
	'title'    => 'V60: Vores bud på de 5 bedste',
	'excerpt'  => 'Hario V60 er tragten, mange starter med, når filterkaffen skal brygges i hånden. Her er vores bud på de 5 bedste V60-droppere og -sæt fra de butikker, vi samarbejder med – fra den enkle plasttragt til et komplet bryggestativ.',
	'more_cat' => 'pour-over',
	'intro'    => <<<'HTML'
<p>En V60 er en kegleformet kaffetragt fra japanske Hario, og den er blevet et fast syn på caféer og i køkkener, hvor man tager sin filterkaffe alvorligt. Du hælder selv vandet over kaffen, så du bestemmer tempoet, mængden og temperaturen. Det giver en klar kop med tydelige smagsnuancer – og en lille morgenrutine, som mange holder af.</p>
<p>Her er vores bud på de 5 bedste V60-modeller fra de butikker, vi samarbejder med. Listen spænder fra en billig tragt i plast over keramik og glas og en modulær nyfortolkning til et sæt med et fritstående stativ. De fleste er i størrelse 02, som passer til de fleste husstande. Under valgene kan du læse, hvad du skal tænke over, før du køber din V60.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4977642723122',
			'eans'    => [ '4977642723122', '4977642729735', '4977642729759', '4977642143364' ],
			'price'   => 219,
			'name'    => 'Hario V60 Kaffedripper 02 Keramik',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Den klassiske V60 i keramik – et solidt og pænt udgangspunkt for pour over derhjemme.',
			'why'     => <<<'HTML'
<p>Keramikudgaven er for mange den egentlige V60. Den har den kendte kegleform, og den glaserede overflade ser rolig og ren ud på køkkenbordet. Keramik er tungt og står godt fast på koppen eller kanden, så tragten ikke vipper, mens du hælder.</p>
<p>Materialet holder på varmen, når det først er varmet op, så husk at skylle tragten og filteret med kogende vand inden brygningen. Størrelse 02 er den mest alsidige og rækker både til en enkelt kop og til et par stykker. Er du i tvivl om, hvilken V60 du skal vælge, er det her et sikkert sted at begynde.</p>
HTML,
			'good'    => [ 'Dig, der vil have den klassiske V60', 'Et fast sted på køkkenbordet' ],
			'less'    => [ 'Rejser og ture, hvor den kan blive tabt' ],
		],
		[
			'ean'     => '4977642730472',
			'price'   => 45,
			'name'    => 'Hario V60 Kaffedripper 02 Plast',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Den billigste vej ind i V60-verdenen: samme form som de dyrere udgaver, lavet i hvid plast.',
			'why'     => <<<'HTML'
<p>Vil du prøve pour over uden at bruge mange penge, er plastudgaven svær at komme uden om. Formen er den samme som på de dyrere modeller, så kaffen brygges på samme måde. Forskellen ligger i materialet og i, hvor længe tragten skal stå og se pæn ud.</p>
<p>Plast er let og går ikke i stykker, hvis den glider ud af hånden i vasken. Den er også et godt valg til sommerhuset, campingvognen eller kontoret. Og fordi plast ikke selv suger meget varme, behøver den kun en kort skylning med varmt vand, før du går i gang.</p>
HTML,
			'good'    => [ 'Første skridt ind i pour over', 'Sommerhus, kontor og tur' ],
			'less'    => [ 'Dig, der vil have en tragt, der pynter' ],
		],
		[
			'ean'     => '4977642730137',
			'price'   => 199,
			'name'    => 'Hario V60 Glasdripper 02',
			'role'    => 'Bedst i glas',
			'reviews' => [],
			'verdict' => 'V60 i størrelse 02 lavet af varmefast glas og sat i en holder, du kan tage af.',
			'why'     => <<<'HTML'
<p>Glasudgaven giver dig den kendte V60-kegle i et materiale, du kan se igennem. Du følger med i, hvordan vandet trækker gennem kaffen, og det gør det lettere at lære, hvordan dit tempo påvirker brygningen. Tragten sidder i en holder, som kan tages af, når den skal gøres ren.</p>
<p>Glas tager ikke smag til sig og skylles hurtigt rent, så den er god til daglig brug. Den kræver dog lidt mere omtanke i vasken end plast og metal. Størrelse 02 passer til de fleste, uanset om du brygger til dig selv eller til et par stykker.</p>
HTML,
			'good'    => [ 'Dig, der kan lide at se kaffen løbe igennem', 'Et lyst og let udtryk på køkkenbordet' ],
			'less'    => [ 'Rejser og ture, hvor den kan blive tabt' ],
		],
		[
			'ean'     => '4977642031623',
			'price'   => 269,
			'name'    => 'Hario V60 Suiren Dripper',
			'role'    => 'Mest nytænkende',
			'reviews' => [],
			'verdict' => 'En moderne udgave af V60 med en stabil base og 12 ribber, der klikkes på og af.',
			'why'     => <<<'HTML'
<p>Suiren er Harios modulære take på V60. Tragten står på en stabil base, og de 12 ribber, der styrer vandets vej langs filteret, kan tages af og klikkes på plads igen. Selve brygningen er den samme pour over-metode som i de klassiske modeller, så du hælder stadig selv og bestemmer tempoet.</p>
<p>Når ribberne kan tages af, er det let at komme til alle dele, når den skal vaskes. Den er et godt bud til dig, der allerede kender V60 og gerne vil have noget lidt anderledes på køkkenbordet – eller som bare kan lide gennemtænkt design.</p>
HTML,
			'good'    => [ 'Dig, der vil have en anderledes V60', 'Nem adskillelse ved rengøring' ],
			'less'    => [ 'Dig, der bare vil have den enkleste tragt' ],
		],
		[
			'ean'     => '4977642021327',
			'price'   => 859,
			'name'    => 'Hario V60 Arm Stand Glasdripper sæt',
			'role'    => 'Luksusvalget',
			'reviews' => [],
			'verdict' => 'Komplet V60-opstilling med glastragt på et fritstående, stabilt armstativ i sort finish.',
			'why'     => <<<'HTML'
<p>Vil du have en rigtig café-opstilling hjemme, er Arm Stand-sættet oplagt. Glastragten hænger i et fritstående stativ med en arm, så der er fri plads under tragten til kande, kop eller en kaffevægt. Du kan se kaffen dryppe igennem, og hele opstillingen bliver et lille midtpunkt i køkkenet.</p>
<p>Stativet er stabilt og gør det let at holde øje med brygningen, mens du hælder. Det er den dyreste model på listen, og du betaler mest for oplevelsen og udseendet – selve brygningen foregår med den samme V60-form som i de billigere tragte.</p>
HTML,
			'good'    => [ 'Kaffenørden, der vil have en flot opstilling', 'Brygning direkte på kaffevægten' ],
			'less'    => [ 'Små køkkener med lidt bordplads', 'Dig, der vil holde udgiften nede' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige V60</h2>
<p>Alle V60-tragte bygger på den samme idé: en kegle med riller på indersiden og ét stort hul i bunden. Navnet kommer fra vinklen på 60 grader. Fordi vandet løber frit igennem, er det dig, der styrer brygningen med dit tempo, når du hælder. Forskellen mellem modellerne ligger især i materialet, størrelsen og om du får en kande med. Se alle <a href="/kaffebrygning/pour-over/">pour over-tragte</a> med aktuelle priser, eller læs vores bredere guide til <a href="/pour-over-kaffebrygger/">pour over kaffebryggere</a>, hvis du også overvejer andre typer.</p>
<h2>Plast, keramik, glas eller metal</h2>
<p>En V60 i plast er billig, let og holder til at blive tabt. Keramik er tungt og stabilt og holder på varmen, men skal varmes godt op først. Glas er pænt og nemt at holde rent, men kan gå i stykker. Metal er let, robust og bliver hurtigt varmt. Smagsforskellen er lille, når du forvarmer tragten, så vælg ud fra, hvor og hvor ofte den skal bruges.</p>
<h2>Størrelse 01, 02 eller 03</h2>
<p>V60 fås i flere størrelser. 01 er den lille til en enkelt kop, 02 er den mest udbredte og klarer fra én til flere kopper, og 03 er til større portioner. Vælger du 02, har du mest frihed, og det er også den størrelse, det er nemmest at finde filtre til. Husk, at filteret skal passe til tragtens størrelse – se <a href="/kaffebrygning/kaffefilter/">kaffefiltre</a>.</p>
<h2>Udstyret, der gør brygningen bedre</h2>
<p>En V60 kræver en roligere hånd end en kaffemaskine. En <a href="/kaffebrygning/kedel-til-kaffe/">kedel med svanehals</a> gør det lettere at hælde i en tynd, jævn stråle. En <a href="/kaffevaegt/">kaffevægt</a> hjælper dig med at ramme forholdet mellem kaffe og vand hver gang. Og kaffen bør males mellemfint og helst lige før brygning – fx i en <a href="/manuel-kaffekvaern/">manuel kaffekværn</a> eller en <a href="/elektrisk-kaffekvaern/">elektrisk kaffekværn</a>.</p>
<h2>Sådan brygger du med en V60</h2>
<p>Fold filteret langs sømmen, sæt det i tragten, og skyl det med varmt vand, så papirsmagen forsvinder og tragten bliver varm. Hæld skyllevandet ud. Kom den malede kaffe i, hæld lidt vand over, og lad kaffen svulme op et halvt minuts tid. Hæld derefter resten af vandet i rolige cirkler. Smager kaffen sur, så mal finere; smager den bitter, så mal grovere.</p>
HTML,
	'faq'      => [
		[ 'Hvad er en V60?', 'En V60 er en kegleformet kaffetragt fra Hario til pour over. Du sætter et papirfilter i, kommer malet kaffe i og hælder varmt vand over i hånden.' ],
		[ 'Hvilken størrelse V60 skal jeg vælge?', 'Størrelse 02 er det sikre valg for de fleste. Den kan brygge både en enkelt kop og flere kopper, og filtrene er nemme at finde.' ],
		[ 'Er en V60 i plast lige så god som en i keramik?', 'Ja, formen er den samme, så kaffen brygges på samme måde. Plast er billigere og robust, mens keramik er tungere og ser mere eksklusiv ud.' ],
		[ 'Hvilke filtre passer til en V60?', 'Brug kegleformede filtre i samme størrelse som tragten, fx 02-filtre til en V60 02. Almindelige filtre til kaffemaskiner har en anden form og passer ikke godt.' ],
		[ 'Hvor groft skal kaffen males til V60?', 'Mellemfint – lidt finere end til stempelkande og grovere end til espresso. Juster efter smagen: finere, hvis kaffen er sur, og grovere, hvis den er bitter.' ],
	],
];
