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
<p>Her er vores bud på de 5 bedste kaffebønner til hverdagsbrug. Vi har valgt en blød, økologisk filterkaffe, en kilopose med ren arabica, en italiensk blanding, en frugtig kaffe fra Etiopien og en sød brasiliansk kaffe til den lille husstand. Har du en espressomaskine og leder specifikt efter espressoristning, så kig i stedet i vores guide til <a href="/bedste-espressoboenner/">espressobønner</a>. Her handler det om bønner, der fungerer til den daglige kop.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7350125160046',
			'price'   => 149,
			'name'    => 'Gringo Prime Brew kaffebønner 500 g',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Blød og velbalanceret filterkaffe af økologiske bønner fra primært Etiopien og Peru, med naturlig sødme og frugtige noter.',
			'why'     => <<<'HTML'
<p>Prime Brew er ristet med filterkaffe for øje og er en god hverdagskaffe, hvis du vil have smag uden at skulle tænke over det. Kaffen er blød og velbalanceret med en naturlig sødme, og bønnerne kommer primært fra Etiopien og Peru, hvilket giver en let og frugtig kop med noter af søde bær.</p>
<p>Bønnerne er økologiske, og en pose på 500 gram holder et stykke tid i en husstand med to kaffedrikkere. Den passer til filtermaskine og håndbrygning, og den er et godt sted at begynde, hvis du vil væk fra færdigmalet kaffe og opdage, hvor meget smag friskmalede bønner giver.</p>
HTML,
			'good'    => [ 'Daglig filterkaffe', 'Dig, der kan lide en blød og let frugtig kop' ],
			'less'    => [ 'Dig, der vil have kraftig, mørk kaffe' ],
		],
		[
			'ean'     => '8004399020450',
			'price'   => 199,
			'name'    => "De'Longhi Caffè Crema kaffebønner 1 kg",
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Kilopose med 100 % arabica fra Brasilien, Etiopien og Indien – en lys ristning med sødme og en aromatisk eftersmag.',
			'why'     => <<<'HTML'
<p>Går der mange kopper igennem i løbet af en uge, giver det mening at købe bønnerne i kilovis. Caffè Crema fra De'Longhi er en blanding af ren arabica fra tre oprindelser: Brasilien, Etiopien og Indien. Ristningen er lys, og resultatet er en kaffe med fin krop, søde noter og en eftersmag, der bliver hængende.</p>
<p>Den store pose passer godt til familien eller arbejdspladsen, og den er et oplagt valg til en fuldautomat, som bruger bønner hver dag. Luk posen godt efter brug, eller hæld en del over i en tæt dåse, så aromaen holder hele vejen ned.</p>
HTML,
			'good'    => [ 'Husstande, der drikker meget kaffe', 'Fuldautomatiske maskiner' ],
			'less'    => [ 'Dig, der helst vil have en mørk og kraftig ristning' ],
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
			'ean'     => '8003753970066',
			'price'   => 79,
			'name'    => 'Illy Ethiopia kaffebønner 250 g',
			'role'    => 'Til den nysgerrige',
			'reviews' => [],
			'verdict' => 'Kaffe fra Etiopien med en frisk og frugtig smagsprofil, til dig der vil smage, hvor forskellig kaffe kan være.',
			'why'     => <<<'HTML'
<p>Etiopien er et af de lande, hvor kaffen har de dybeste rødder, og bønner herfra er kendt for at smage anderledes end de klassiske, mørke blandinger. Illy Ethiopia har en frisk og frugtig profil, og når bønnerne kommer fra ét land, kan du tydeligere smage, hvad oprindelsen betyder for koppen.</p>
<p>Posen på 250 gram er en overkommelig størrelse, når du vil prøve noget nyt uden at binde dig til store mængder. Bryg kaffen som filter eller i stempelkande, hvor de lyse og frugtige nuancer får plads.</p>
HTML,
			'good'    => [ 'Dig, der vil udforske kaffens oprindelse', 'Frugtig kaffe til filter og stempelkande' ],
			'less'    => [ 'Dig, der vil have en klassisk, mørk hverdagskaffe' ],
		],
		[
			'ean'     => '9780201379624',
			'price'   => 99,
			'name'    => 'Gringo Brasilien Pereira Sweet Natural kaffebønner 250 g',
			'role'    => 'Til den lille husstand',
			'reviews' => [],
			'verdict' => 'Brasiliansk kaffe i en lille pose med naturlig sødme og en rund, karamelagtig smag med god fylde.',
			'why'     => <<<'HTML'
<p>Pereira Sweet Natural er bønner fra Brasilien, og smagen lever op til navnet: rund og karamelagtig med en naturlig sødme og en fyldig krop. Det er en kaffe, der er let at holde af, også for dem, der ellers synes, at enkeltoprindelser kan smage for syrligt.</p>
<p>Bønnerne kan bruges bredt, fra filterkaffe og stempelkande til espresso, så du behøver ikke en bestemt maskine. Posen på 250 gram passer til en husstand, hvor kun én eller to drikker kaffe, og bønnerne når at blive brugt, mens de stadig er friske.</p>
HTML,
			'good'    => [ 'Små husstande', 'Dig, der kan lide en sød og rund kop' ],
			'less'    => [ 'Store kaffedrikkere, hvor posen hurtigt er tom' ],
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
		[ 'Hvilke kaffebønner er bedst til hverdagsbrug?', 'Mellemristede bønner med en afbalanceret smag er bedst til hverdagsbrug, fordi de fungerer i de fleste maskiner. Gringo Prime Brew er vores favorit, fordi den er blød, velbalanceret og nem at holde af.' ],
		[ 'Er arabica bedre end robusta?', 'Nej, de to er forskellige, ikke bedre eller dårligere. Arabica giver blød og aromatisk smag, mens robusta giver kraft og fylde, og mange blandinger bruger begge dele.' ],
		[ 'Hvor længe holder kaffebønner sig friske?', 'Bønner smager bedst i de første uger efter, at posen er åbnet. De bliver ikke direkte dårlige efter det, men aromaen aftager gradvist.' ],
		[ 'Skal kaffebønner opbevares i køleskab eller fryser?', 'Nej, opbevar dem ved stuetemperatur i en tæt pose eller dåse. Køleskab og fryser kan give fugt og kondens, som skader smagen.' ],
		[ 'Kan man bruge espressobønner i en filtermaskine?', 'Ja, det kan man sagtens. Smagen bliver typisk mørkere og mere bitter end med bønner, der er ristet til filter, men det er et spørgsmål om smag og ikke om, hvad maskinen kan.' ],
		[ 'Hvor mange gram kaffebønner skal jeg bruge pr. kop?', 'Regn med omkring 7-10 gram bønner til en almindelig kop kaffe. Brug lidt mere, hvis du kan lide kaffen stærk, og lidt mindre, hvis den er for kraftig.' ],
		[ 'Hvad betyder enkeltoprindelse på kaffe?', 'Enkeltoprindelse betyder, at bønnerne kommer fra ét bestemt sted, fx et bestemt land eller en bestemt region. Smagen afspejler stedet, i modsætning til en blanding, hvor flere sorter er sat sammen for at få en ensartet smag.' ],
		[ 'Er økologiske kaffebønner dyrere?', 'Ofte er de lidt dyrere end tilsvarende bønner uden økologimærke. Prisforskellen varierer fra mærke til mærke, så tjek kiloprisen.' ],
		[ 'Skal jeg male bønnerne selv?', 'Det giver den friskeste kaffe, fordi aromaen forsvinder hurtigt efter formaling. Har du ikke en kværn, er en fuldautomatisk maskine eller en kaffekværn nem at komme i gang med.' ],
		[ 'Hvilken kaffe passer til stempelkande?', 'Mellem- til mørkristede bønner malet groft passer godt til stempelkande. Kan du lide en lettere og mere frugtig kop, fungerer filterbønner som Prime Brew også fint.' ],
	],
];
