<?php
/**
 * Ny købsguide (30. nov. 2026). Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-kaffeboenner',
	'date'     => '2026-11-30 12:00:00',
	'keyword'  => 'kaffebønner',
	'title'    => 'Kaffebønner: Vores bud på de 5 bedste til hverdagen',
	'excerpt'  => 'Hele kaffebønner giver friskere kaffe i koppen, men udvalget er stort. Her er vores bud på de 5 bedste kaffebønner til hverdagsbrug fra de butikker, vi samarbejder med.',
	'more_cat' => 'hele-kaffeboenner',
	'intro'    => <<<'HTML'
<p>Den, der har malet bønner lige før brygning, kender forskellen. Duften fylder køkkenet, og kaffen får en rundhed, som færdigmalet kaffe sjældent når. Men hylderne er fyldt med poser i alle farver, og det er svært at se, hvad der egentlig passer til din maskine og din smag.</p>
<p>Her er vores bud på de 5 bedste kaffebønner til hverdagsbrug. Vi har valgt en blød filterkaffe, en fyldig klassiker i stor pose, en italiensk blanding, en økologisk enkeltoprindelse og en brasiliansk dåse til den lille husstand. Har du en espressomaskine og leder specifikt efter espressoristning, så kig i stedet i vores guide til <a href="/bedste-espressoboenner/">espressobønner</a>. Her handler det om bønner, der fungerer til den daglige kop.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7350125160008',
			'price'   => 169,
			'name'    => 'Gringo Daily Brew kaffebønner 500 g',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Blød og velafbalanceret kaffe med noter af ristede mandler og hasselnødder, til rolige pauser og daglig brug.',
			'why'     => <<<'HTML'
<p>Daily Brew er navngivet efter netop den situation, de fleste af os står i: en almindelig hverdag, hvor kaffen skal være god uden at kræve opmærksomhed. Smagsprofilen er blød og afbalanceret med en behagelig fylde, og noterne af ristede mandler og hasselnødder gør den let at holde af, også hvis du ikke plejer at drikke syrlig kaffe.</p>
<p>Posen på 500 gram rækker langt i en husstand med to kaffedrikkere, og bønnerne passer til både stempelkande, filtermaskine og bønnemaskine. Det gør den til et godt sted at starte, hvis du vil væk fra færdigmalet kaffe.</p>
HTML,
			'good'    => [ 'Daglig filter- og stempelkaffe', 'Dig, der foretrækker blød smag' ],
			'less'    => [ 'Dig, der vil have kraftig, mørk kaffe' ],
		],
		[
			'ean'     => '4002720009741',
			'price'   => 129,
			'name'    => 'Melitta Bella Crema Intenso kaffebønner 1 kg',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Kilosæk med 100 % arabica og en styrke på 4 ud af 5, som giver kraftig smag til en fornuftig kilopris.',
			'why'     => <<<'HTML'
<p>Bella Crema Intenso er valget, når du drikker meget kaffe, og vil have kilopris og kvalitet til at gå op. Bønnerne er ren arabica, og styrken er angivet til 4 ud af 5, så smagen er tydelig og kraftig uden at være overdrevet bitter.</p>
<p>En pose på et kilo er praktisk til en familie eller et lille kontor, og den passer godt til en fuldautomatisk maskine, hvor der går mange bønner igennem. Husk at opbevare posen tæt lukket, så de sidste kopper smager lige så godt som de første.</p>
HTML,
			'good'    => [ 'Familien med højt kaffeforbrug', 'Fuldautomatiske maskiner' ],
			'less'    => [ 'Dig, der vil have lette, blomsteragtige toner' ],
		],
		[
			'ean'     => '8000070083837',
			'price'   => 109,
			'name'    => 'Lavazza Tales of Roma kaffebønner 450 g',
			'role'    => 'Den italienske blanding',
			'reviews' => [],
			'verdict' => 'Balanceret blanding af arabica og robusta inspireret af Rom, i en pose på 450 gram.',
			'why'     => <<<'HTML'
<p>Tales of Roma samler udvalgte arabica- og robustabønner i en blanding, der er harmonisk og har karakter. Robustaen giver kraft og en klassisk italiensk fylde, mens arabicaen holder smagen rund, så den fungerer, uanset om du brygger i en maskine eller i en kande.</p>
<p>Prisen er lav i forhold til, hvor ordentlig smagen er, og posen på 450 gram er lige tilpas, hvis du gerne vil prøve nye blandinger uden at binde dig til store mængder. Den er et naturligt valg for dig, der kan lide italiensk kaffekultur.</p>
HTML,
			'good'    => [ 'Italiensk kaffesmag', 'Dig, der vil prøve en ny blanding billigt' ],
			'less'    => [ 'Dig, der kun drikker ren arabica' ],
		],
		[
			'ean'     => '7350125160138',
			'price'   => 112,
			'name'    => 'Gringo Etiopien Guji Organic kaffebønner 250 g',
			'role'    => 'Til den nysgerrige',
			'reviews' => [],
			'verdict' => 'Økologisk kaffe fra Guji-regionen i Etiopien, til dig der vil smage, hvor forskellig kaffe kan være.',
			'why'     => <<<'HTML'
<p>Guji er en lille region i det sydlige Etiopien, hvor der dyrkes kaffe med stor variation. Det er en enkeltoprindelse, og det betyder, at smagen fortæller om stedet frem for om en fast hus-blanding. Det er netop derfor, den er spændende, hvis du er begyndt at interessere dig for, hvad der gør kaffe forskellig.</p>
<p>Kaffen er økologisk, og posen på 250 gram er en overkommelig størrelse, når du vil prøve noget nyt. Bryg den gerne som filterkaffe eller i stempelkande, hvor de lyse nuancer får lov at komme frem.</p>
HTML,
			'good'    => [ 'Dig, der vil udforske kaffens oprindelse', 'Økologisk kaffe til filter og stempelkande' ],
			'less'    => [ 'Dig, der vil have en klassisk, mørk hverdagskaffe' ],
		],
		[
			'ean'     => '8003753214887',
			'price'   => 85,
			'name'    => 'Illy Brazil kaffebønner 250 g',
			'role'    => 'Billigst ind i dåsen',
			'reviews' => [],
			'verdict' => '100 % arabica fra Brasilien i en dåse på 250 gram med fyldig smag og sødmefulde noter.',
			'why'     => <<<'HTML'
<p>Brazil består udelukkende af arabicabønner, og profilen er fyldig med sødmefulde noter, sådan som mange forbinder med brasiliansk kaffe. Dåsen på 250 gram er lille, så den passer til en husstand, hvor kun én eller to drikker kaffe, og bønnerne ikke skal stå længe.</p>
<p>Prisen gør den til en nem måde at prøve en kendt italiensk mærkevare på, uden at du skal købe en stor pose. Dåsen er desuden praktisk at opbevare bønnerne i.</p>
HTML,
			'good'    => [ 'Små husstande', 'Dig, der vil prøve rene arabicabønner' ],
			'less'    => [ 'Store kaffedrikkere, hvor dåsen hurtigt er tom' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du de rigtige kaffebønner</h2>
<p>Kaffebønner kan være mange ting, og det er let at ende med en pose, der ikke passer til hverken maskine eller smag. Her er de forhold, der betyder mest. Se alle <a href="/kaffe/hele-kaffeboenner/">hele kaffebønner</a> fra butikkerne med aktuelle priser.</p>
<h3>Arabica eller robusta</h3>
<p>Arabica giver som regel en blødere, mere aromatisk og lidt syrlig kaffe, mens robusta bidrager med kraft, bitterhed og en tykkere crema. Mange italienske blandinger kombinerer de to, så du får både fylde og blødhed. Rene arabicabønner passer til dig, der vil have en renere smag. En blanding passer til dig, der kan lide en kraftig kop med mere krop.</p>
<h3>Ristning og smagsprofil</h3>
<p>Lyst ristede bønner fremhæver frugt og syre og passer ofte bedst til filter og stempelkande. Mellemristede bønner er den trygge midte, som de fleste kan lide. Mørkt ristede bønner giver mere bitterhed og noter af kakao og ristede nødder og bruges ofte til espresso og mælkedrikke. Læs beskrivelsen på posen, og vælg ud fra, hvad du plejer at kunne lide.</p>
<h3>Bønner til din maskine</h3>
<p>En fuldautomatisk maskine kan som regel bruge de fleste bønner, men meget olieholdige, mørke bønner kan sætte sig i kværnen over tid. En <a href="/bedste-kaffekvaern/">kaffekværn</a> og en filterbrygger eller stempelkande giver dig frihed til at skifte mellem lyse og mørke bønner. Til espressomaskine kan du med fordel kigge på bønner, der er mærket til espresso.</p>
<h3>Pris pr. kilo og posestørrelse</h3>
<p>Store poser er billigere pr. kilo, men kun en fordel, hvis du bruger bønnerne inden for et par uger efter åbning. Brug en lille pose, hvis du drikker lidt, eller hvis du gerne vil afprøve nye sorter. Regn med, at en gennemsnitlig kop kræver omkring 7-10 gram bønner, så du kan beregne, hvor langt en pose rækker.</p>
<h2>Sådan holder du bønnerne friske</h2>
<p>Kaffe taber aroma, når den møder luft, lys og fugt. Opbevar bønnerne i den lukkede pose eller en tæt dåse et mørkt sted ved stuetemperatur, og undgå at stille dem tæt på komfuret. Mal først lige før brygning, og køb hellere mindre mængder oftere. Har du brug for at stille maskinen rent, så læs vores guide til <a href="/bedste-afkalkningsmiddel/">afkalkningsmiddel</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilke kaffebønner er bedst til hverdagsbrug?', 'Mellemristede bønner med en afbalanceret smag er bedst til hverdagsbrug, fordi de fungerer i de fleste maskiner. Gringo Daily Brew er vores favorit, fordi den er blød og nem at holde af.' ],
		[ 'Er arabica bedre end robusta?', 'Nej, de to er forskellige, ikke bedre eller dårligere. Arabica giver blød og aromatisk smag, mens robusta giver kraft og fylde, og mange blandinger bruger begge dele.' ],
		[ 'Hvor længe holder kaffebønner sig friske?', 'Bønner smager bedst i de første uger efter, at posen er åbnet. De bliver ikke direkte dårlige efter det, men aromaen aftager gradvist.' ],
		[ 'Skal kaffebønner opbevares i køleskab eller fryser?', 'Nej, opbevar dem ved stuetemperatur i en tæt pose eller dåse. Køleskab og fryser kan give fugt og kondens, som skader smagen.' ],
		[ 'Kan man bruge espressobønner i en filtermaskine?', 'Ja, det kan man sagtens. Smagen bliver typisk mørkere og mere bitter end med bønner, der er ristet til filter, men det er et spørgsmål om smag og ikke om, hvad maskinen kan.' ],
		[ 'Hvor mange gram kaffebønner skal jeg bruge pr. kop?', 'Regn med omkring 7-10 gram bønner til en almindelig kop kaffe. Brug lidt mere, hvis du kan lide kaffen stærk, og lidt mindre, hvis den er for kraftig.' ],
		[ 'Hvad betyder enkeltoprindelse på kaffe?', 'Enkeltoprindelse betyder, at bønnerne kommer fra ét bestemt sted, fx en region som Guji i Etiopien. Smagen afspejler stedet, i modsætning til en blanding, hvor flere sorter er sat sammen for at få en ensartet smag.' ],
		[ 'Er økologiske kaffebønner dyrere?', 'Ofte er de lidt dyrere end tilsvarende bønner uden økologimærke. Prisforskellen varierer fra mærke til mærke, så tjek kiloprisen.' ],
		[ 'Skal jeg male bønnerne selv?', 'Det giver den friskeste kaffe, fordi aromaen forsvinder hurtigt efter formaling. Har du ikke en kværn, er en fuldautomatisk maskine eller en kaffekværn nem at komme i gang med.' ],
		[ 'Hvilken kaffe passer til stempelkande?', 'Mellem- til mørkristede bønner malet groft passer godt til stempelkande. En blød kaffe som Daily Brew er en let start.' ],
	],
];
