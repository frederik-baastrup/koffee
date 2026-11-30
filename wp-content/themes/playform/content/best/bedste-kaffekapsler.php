<?php
/**
 * Ny købsguide 30. nov. 2026. Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-kaffekapsler',
	'date'     => '2026-11-30 12:30:00',
	'keyword'  => 'kaffekapsler',
	'title'    => 'Kaffekapsler: Vores bud på de 5 bedste',
	'excerpt'  => 'Mild, kraftig eller koffeinfri? Her er vores bud på de 5 bedste kaffekapsler til Nespresso-maskiner fra de butikker, vi samarbejder med – fra billig hverdagskaffe til komposterbare kapsler og store pakker.',
	'more_cat' => 'kaffekapsler',
	'intro'    => <<<'HTML'
<p>Kaffekapsler er den hurtigste vej til en kop kaffe, men udvalget er enormt, og det er svært at se på pakken, hvad der egentlig er forskellen. Nogle kapsler er milde og lyse, andre er mørke og kraftige. Nogle passer kun til bestemte maskiner, og prisen pr. kop kan variere meget, afhængigt af om du køber en lille pakke eller et stort parti.</p>
<p>Her er vores bud på de 5 bedste kaffekapsler fra de butikker, vi samarbejder med. Alle fem er kompatible med Nespresso Original-maskiner. Du får en mellemristet hverdagskaffe fra Lavazza, en espresso i komposterbare kapsler, en koffeinfri variant til aftenen, en fyldig kaffe fra Illy og en stor pakke med 100 kapsler til dig, der drikker meget kaffe. Under listen gennemgår vi, hvordan du vælger efter smag, kompatibilitet og pris pr. kop.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8000070053465',
			'price'   => 39,
			'name'    => 'Lavazza Qualità Oro kaffekapsler 10 stk.',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Mellemristet italiensk kaffe i kapsler, der er kompatible med Nespresso Original-maskiner.',
			'why'     => <<<'HTML'
<p>Lavazza Qualità Oro er et trygt valg, hvis du vil have en klassisk italiensk kop til en lav pris. Kaffen er mellemristet, hvilket gør den til en alsidig hverdagskaffe, som hverken er sur eller for bitter. Den falder i de fleste kopper, uanset om du drikker den sort eller med et stænk mælk.</p>
<p>Kapslerne er kompatible med Nespresso Original-maskiner, så du kan bruge dem i de fleste af de kendte maskiner fra Nespresso og Sage. Pakken indeholder ti kapsler, og den lave pris pr. pakke gør det nemt at prøve uden at binde dig til en stor mængde.</p>
HTML,
			'good'    => [ 'Hverdagskaffe til en lav pris', 'Dig, der vil prøve kapsler uden stor investering' ],
			'less'    => [ 'Vertuo-maskiner, som bruger andre kapsler' ],
		],
		[
			'ean'     => '7350010861706',
			'price'   => 45,
			'name'    => 'Sjöstrand Coffee Espresso Kiss kaffekapsler 10 stk.',
			'role'    => 'Bedst til espresso',
			'reviews' => [],
			'verdict' => 'Ti komposterbare kapsler med en espresso, der er lavet til at passe i Nespresso-systemet.',
			'why'     => <<<'HTML'
<p>Espresso Kiss er til dig, der vil have en fyldig og afbalanceret espresso og samtidig tænker på, hvad der sker med kapslerne bagefter. Pakken leveres som et sæt med ti komposterbare kapsler, der er udviklet til at passe i Nespresso-systemet.</p>
<p>Smagen beskrives som en kombination af fylde, balance og elegance, og det passer godt til en kop, der skal drikkes uden mælk. Vil du lave en cappuccino eller en latte, kan en kraftig espresso som denne stadig mærkes igennem mælken, fordi smagen er fyldig.</p>
HTML,
			'good'    => [ 'Dig, der lægger vægt på komposterbare kapsler', 'Espressodrikkere' ],
			'less'    => [ 'Dig, der foretrækker en lys og mild kaffe' ],
		],
		[
			'ean'     => '7350010861768',
			'price'   => 45,
			'name'    => 'Sjöstrand Coffee Nightfall Decaf kaffekapsler 10 stk.',
			'role'    => 'Bedst koffeinfri',
			'reviews' => [],
			'verdict' => 'Koffeinfrie kapsler til Nespresso-systemet, så du kan nyde en kop uden at tænke på søvnen.',
			'why'     => <<<'HTML'
<p>Nightfall Decaf er et koffeinfrit alternativ til de stille stunder, når dagen går på hæld. Har du svært ved at sove, hvis du drikker kaffe sent, eller venter du barn og vil skære ned på koffein, er det rart at have en koffeinfri kapsel i skabet, som ikke smager af kompromis.</p>
<p>Kapslerne er kompatible med Nespresso-systemet, og pakken indeholder ti stk. Det er en god idé at have en lille pakke ved siden af de almindelige kapsler, så du kan servere en koffeinfri kop, når gæsterne bliver hængende efter middagen.</p>
HTML,
			'good'    => [ 'Aftenkaffen', 'Dig, der vil skære ned på koffein' ],
			'less'    => [ 'Dig, der leder efter en kraftig morgenkaffe' ],
		],
		[
			'ean'     => '8003753158648',
			'price'   => 45,
			'name'    => 'Illy Nespresso Intenso kapsler 10 stk.',
			'role'    => 'Bedst til kraftig kaffe',
			'reviews' => [],
			'verdict' => 'Intens og fyldig kaffe fra Illy i kapsler til Nespresso, til dig med smag for dybde og karakter.',
			'why'     => <<<'HTML'
<p>Illy Intenso er til dig, der kan lide en kraftig kop med karakter. Kapslerne giver en intens og fyldig kaffeoplevelse og henvender sig til kaffeentusiaster, som sætter pris på dybde i smagen frem for blødhed.</p>
<p>Illy er et kendt navn i italiensk kaffe, og kapslerne kan bruges i Nespresso-maskiner. En kraftig kaffe som denne er også et godt valg, hvis du drikker kaffen med mælk, fordi smagen ikke forsvinder i koppen. Pakken rummer ti kapsler.</p>
HTML,
			'good'    => [ 'Kaffedrikkere med smag for kraftig kaffe', 'Dig, der drikker kaffe med mælk' ],
			'less'    => [ 'Dig, der foretrækker mild og lys kaffe' ],
		],
		[
			'ean'     => '7350010861690',
			'price'   => 345,
			'name'    => 'Sjöstrand Coffee You, me, Lungo kaffekapsler 100 stk.',
			'role'    => 'Bedst til store forbrugere',
			'reviews' => [],
			'verdict' => 'Stor pakke med 100 kapsler med lysristet kaffe af 100 % arabicabønner fra Peru og Honduras.',
			'why'     => <<<'HTML'
<p>Drikker du flere kopper kaffe om dagen, eller bruger I kapselmaskinen på kontoret, giver en stor pakke mening. You, me, Lungo kommer med 100 kapsler, og det betyder færre bestillinger og normalt en lavere pris pr. kop end i de små pakker.</p>
<p>Kaffen er en lysristet blanding af 100 % arabicabønner fra Peru og Honduras og er lavet til de stille stunder, hvor du vil stoppe op og nyde en lungo. Den lyse ristning gør den mild og afbalanceret, og den passer til dem, der drikker kaffe uden mælk.</p>
HTML,
			'good'    => [ 'Kontorer og store husstande', 'Dig, der vil have lavere pris pr. kop' ],
			'less'    => [ 'Dig, der gerne vil prøve mange smage' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du de rigtige kaffekapsler</h2>
<p>Start med din maskine. Kapsler er ikke universelle, og et system passer ikke nødvendigvis til et andet. Når du ved, hvilket system din maskine bruger, kan du vælge efter smag, ristning og pris. Du kan se hele udvalget i kategorien <a href="/kaffe/kaffekapsler/">kapsler</a>.</p>
<h3>Tjek kompatibilitet først</h3>
<p>Nespresso Original, Nespresso Vertuo og Dolce Gusto er tre forskellige kapselsystemer, og kapslerne kan ikke byttes rundt. Alle kapsler i denne guide er kompatible med Nespresso Original-maskiner. Har du en Vertuo-maskine eller en anden type, skal du vælge kapsler, der udtrykkeligt er lavet til netop den. Står du og skal købe maskine, kan du læse vores guide til den <a href="/bedste-nespresso-maskine/">bedste Nespresso-maskine</a> eller den <a href="/bedste-kapselmaskine/">bedste kapselmaskine</a>.</p>
<h2>Ristning og smag</h2>
<p>Lysristet kaffe er som regel mildere og mere frugtig, mens mørkristet kaffe er kraftigere, mere bitter og ofte med noter af krydderi og chokolade. Mellemristet ligger midt imellem og er det sikre valg, hvis du ikke ved, hvad du kan lide. Mange pakker har en intensitetsskala, men den er ikke ens fra mærke til mærke, så brug den som en vejledning, ikke en facitliste.</p>
<h2>Koffeinfri kapsler</h2>
<p>Koffeinfri kaffe er nemmere at få end før, og en kapsel er en praktisk måde at have den ved hånden. Vælg den til aftenkoppen eller til gæster, der ikke vil have koffein. Smagen er ofte lidt mildere end almindelig kaffe, så en mørk ristning kan kompensere, hvis du savner fylde.</p>
<h2>Pris pr. kop</h2>
<p>Se altid på prisen pr. kapsel, ikke prisen pr. pakke. En pakke med ti kapsler er billig at købe, men en pakke med 100 giver som regel den laveste pris pr. kop. Regn med, hvor mange kopper du drikker på en uge, og vælg pakkestørrelse derefter. Drikker du kun nogle få kopper, behøver du ikke binde penge i et stort lager, især fordi kaffen smager bedst, når den er frisk.</p>
<h2>Kapsler og miljø</h2>
<p>Kapsler af aluminium og plastik skal sorteres rigtigt, og nogle mærker laver komposterbare kapsler, som i stedet kan komme i madaffaldet efter producentens anvisning. Er miljø vigtigt for dig, kan det være værd at vælge dem. Drikker du meget kaffe, og vil du have mindre affald, kan en <a href="/bedste-espressomaskine/">espressomaskine</a> med bønner være et alternativ. Opbevar kapslerne tørt og mørkt, så smagen holder sig.</p>
HTML,
	'faq'      => [
		[ 'Hvad er de bedste kaffekapsler?', 'Det afhænger af din smag og din maskine. Lavazza Qualità Oro er et godt mellemristet valg, Illy Intenso er til dig, der vil have kraftig kaffe, og Sjöstrand Nightfall Decaf er et koffeinfrit alternativ.' ],
		[ 'Kan alle kaffekapsler bruges i Nespresso-maskiner?', 'Nej. Nespresso Original, Nespresso Vertuo og Dolce Gusto bruger forskellige kapsler. Alle kapsler i denne guide er kompatible med Nespresso Original-maskiner.' ],
		[ 'Hvad er forskellen på lys og mørk ristning?', 'Lysristet kaffe er mildere og mere frugtig, mens mørkristet kaffe er kraftigere og mere bitter. Mellemristet ligger midt imellem.' ],
		[ 'Findes der koffeinfrie kaffekapsler?', 'Ja. Sjöstrand Nightfall Decaf er et koffeinfrit valg til Nespresso-systemet.' ],
		[ 'Hvilke kaffekapsler er billigst pr. kop?', 'Store pakker er som regel billigst pr. kop. En pakke med 100 kapsler giver normalt en lavere pris pr. kapsel end en pakke med ti.' ],
		[ 'Kan man bruge kompatible kapsler i en Nespresso-maskine?', 'Ja, i Original-maskiner. Kapsler fra mærker som Lavazza, Illy og Sjöstrand er lavet til at passe i systemet.' ],
		[ 'Er komposterbare kapsler bedre for miljøet?', 'De kan være et bedre valg, hvis du følger producentens anvisning til bortskaffelse. Tjek altid pakken for, hvordan kapslerne skal sorteres.' ],
		[ 'Hvor længe holder kaffekapsler?', 'Kapsler holder længe, fordi de er lukkede, men smagen er bedst, når kaffen er frisk. Se datoen på pakken, og opbevar kapslerne tørt og mørkt.' ],
		[ 'Hvilken kaffekapsel passer til latte og cappuccino?', 'En kraftig kaffe som Illy Intenso eller en espresso som Sjöstrand Espresso Kiss kan mærkes igennem mælken.' ],
	],
];
