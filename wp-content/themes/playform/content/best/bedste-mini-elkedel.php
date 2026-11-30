<?php
/**
 * Ny købsguide (30. nov. 2026). Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-mini-elkedel',
	'date'     => '2026-11-30 12:00:00',
	'keyword'  => 'rejseelkedel',
	'title'    => 'Rejseelkedel: Vores bud på de 5 bedste mini elkedler',
	'excerpt'  => 'En lille elkedel på 0,5-0,8 liter koger hurtigt til en enkelt kop og fylder næsten ingenting. Her er vores bud på de 5 bedste mini og rejseelkedler fra de butikker, vi samarbejder med.',
	'more_cat' => 'kedel-til-kaffe',
	'intro'    => <<<'HTML'
<p>Til én kop te eller instant kaffe behøver du ikke koge halvanden liter vand. En lille elkedel på 0,5-0,8 liter er hurtigere, bruger mindre strøm og fylder mindre på bordet. Den er en oplagt løsning på kontoret, på kollegieværelset, i sommerhuset og på rejsen.</p>
<p>Her er vores bud på de 5 bedste mini og rejseelkedler. Du får en rigtig rejsemodel med tilbehør, en enkel budgetmodel, en designkedel med klassisk udtryk, en model med svanehals til præcis hældning og en stilfuld kedel, der ligner en komfurkedel. Nederst forklarer vi, hvad du skal tænke på med spænding, sikkerhed og kalk.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7044876099624',
			'price'   => 225,
			'name'    => 'Wilfa TK-1000 rejseelkedel 0,5 l',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Rejseelkedel på 0,5 liter og 1000 watt, der kan regulere spændingen mellem 120 og 230 volt, med rejsetaske.',
			'why'     => <<<'HTML'
<p>TK-1000 er bygget til at rejse. Den kan regulere spændingen mellem 120 og 230 volt, så den kan bruges i udlandet, og en praktisk rejsetaske følger med. Strømforbruget er 1000 watt, og kedlen har skjult varmelegeme, som gør den nem at rengøre, samt sikring mod overophedning.</p>
<p>Der er desuden en kontrollampe i håndtaget. Med 0,5 liter har du vand til et par kopper te eller kaffe. Det gør den til et godt valg til ferie, forretningsrejser og sommerhus.</p>
HTML,
			'good'    => [ 'Rejser og ferie', 'Sommerhus og kontor' ],
			'less'    => [ 'Dig, der skal koge vand til mange kopper' ],
		],
		[
			'ean'     => '0699965157357',
			'price'   => 200,
			'name'    => 'Bodum Bistro elkedel 0,5 l',
			'role'    => 'Billigst og enklest',
			'reviews' => [],
			'verdict' => 'Enkel elkedel på 0,5 liter, der slukker af sig selv og lader sig løfte af basen.',
			'why'     => <<<'HTML'
<p>Bistro er en stilren og enkel elkedel, der bruger et minimum af strøm og hurtigt kommer op på den rette temperatur. Kedlen slukker af sig selv, og den er nem at løfte af basen, hvor ledningen sidder.</p>
<p>Prisen er lav, og 0,5 liter er nok til en eller to kopper. Det er et godt valg til kontoret eller kollegieværelset, hvor du bare vil have varmt vand uden fnidder.</p>
HTML,
			'good'    => [ 'Kontor og kollegieværelse', 'Dig, der vil have det enkelt' ],
			'less'    => [ 'Dig, der skal bruge stor kapacitet' ],
		],
		[
			'ean'     => '5709846035713',
			'price'   => 399,
			'name'    => 'Stelton EM77 mini elkedel 0,5 l, hvid',
			'role'    => 'Til designelskeren',
			'reviews' => [],
			'verdict' => 'Mini-udgave af den klassiske EM77 på 0,5 liter, med enkelt og rent design.',
			'why'     => <<<'HTML'
<p>EM77 mini er til små køkkener, hvor den kan stå fremme uden at fylde. Designet er enkelt og rent og giver et let og moderne udtryk, der passer ind overalt. Den kan bruges til en kop te, instant kaffe og meget mere, både hjemme og på farten.</p>
<p>Prisen er højere end budgetmodellerne, men du betaler for det samme formsprog, som kendes fra den store EM77. Den fås også i flere farver, og den findes i sand.</p>
HTML,
			'good'    => [ 'Små køkkener og pænt design', 'Gave til dem, der har alt' ],
			'less'    => [ 'Dig, der vil have laveste pris' ],
		],
		[
			'ean'     => '7044876099440',
			'price'   => 569,
			'name'    => 'Wilfa WSPOK-1000B elkedel 0,8 l',
			'role'    => 'Med svanehals',
			'reviews' => [],
			'verdict' => 'Elkedel på 0,8 liter med unik svanehals, der kan hælde præcist til te, kaffe og varmt vand.',
			'why'     => <<<'HTML'
<p>WSPOK-1000B skiller sig ud med sin svanehals, som giver en kontrolleret og fin hældning. Det er en fordel, hvis du brygger pour over-kaffe, hvor vandet skal fordeles roligt over kaffen. Samtidig kan den hurtigt bringe vand i kog til te, kaffe eller nudler.</p>
<p>Med 0,8 liter er den lidt større end de andre mini-kedler i guiden. Den er det dyreste valg, men også det mest nyttige, hvis du bruger kedlen til håndbrygget kaffe. Se vores guide til <a href="/pour-over-kaffebrygger/">pour over-kaffebrygger</a>.</p>
HTML,
			'good'    => [ 'Pour over og håndbrygget kaffe', 'Præcis hældning' ],
			'less'    => [ 'Dig, der leder efter billigste model' ],
		],
		[
			'ean'     => '0699965611033',
			'price'   => 600,
			'name'    => 'Bodum Ottoni elkedel 0,5 l, sort',
			'role'    => 'Den klassiske komfurkedel',
			'reviews' => [],
			'verdict' => 'Elkedel på 0,5 liter inspireret af en klassisk komfurkedel, i funktionelt design med god ydeevne.',
			'why'     => <<<'HTML'
<p>Ottoni er inspireret af en klassisk komfurkedel, men med et moderne og legende præg. Den kombinerer funktionelt design og god ydeevne, og den passer til køkkenbordet, hvor den er pæn nok til at stå fremme.</p>
<p>Prisen er høj for en så lille kedel, så den er mest for dig, der sætter pris på udseendet og vil have noget særligt. Kapaciteten på 0,5 liter er ligesom hos de øvrige tilpasset en enkelt eller to kopper.</p>
HTML,
			'good'    => [ 'Køkkenbordet', 'Dem, der vil have retro udtryk' ],
			'less'    => [ 'Dig, der går efter pris' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en mini elkedel</h2>
<p>Små elkedler adskiller sig fra de store på kapacitet og pris, men også på de ting, du ikke kan se. Her er det, du skal tjekke. Se alle <a href="/kaffebrygning/kedel-til-kaffe/">kedler til kaffe</a> fra butikkerne.</p>
<h3>Kapacitet</h3>
<p>0,5 liter svarer til to kopper, og det er nok til de fleste enkeltpersoner. 0,8-1 liter giver plads til flere kopper og til at fylde en termokande. Skal du koge til mere end to personer, bør du se på de større modeller i vores guide til <a href="/bedste-elkedel/">elkedler</a>.</p>
<h3>Spænding og rejse</h3>
<p>Skal kedlen med til udlandet, er det vigtigt at tjekke, om den kan skifte mellem forskellige spændinger. Wilfa TK-1000 kan regulere mellem 120 og 230 volt. Andre kedler er kun beregnet til 230 volt og kan blive ødelagt i lande med andre netspændinger. Husk også en rejseadapter til stikket.</p>
<h3>Sikkerhed og rengøring</h3>
<p>Vælg en kedel med automatisk slukning og sikring mod overophedning, især hvis den står på kontoret eller bruges af børn. Skjult varmelegeme gør det nemt at tørre efter, og det er lettere at holde fri for kalk. Afkalk jævnligt, og læs vores guide til <a href="/bedste-afkalkningsmiddel/">afkalkningsmiddel</a>.</p>
<h2>Kaffe og te med den lille kedel</h2>
<p>Til te kan du bruge vandet direkte efter kogning. Til kaffe, især filter og pour over, er det bedre at lade vandet hvile et øjeblik, så det ikke er helt kogende. Har du en svanehals, kan du hælde langsomt og kontrolleret. Til instant kaffe og hurtige kopper er en lille kedel hurtigere end at tænde en kaffemaskine. Se også vores guides til <a href="/bedste-v60/">V60</a> og <a href="/bedste-smeg-elkedel/">Smeg elkedel</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste mini elkedel?', 'Wilfa TK-1000 på 0,5 liter er vores favorit, fordi den både er lille, har rejsetaske og kan regulere spændingen mellem 120 og 230 volt. Vil du have et enkelt design, er Bodum Bistro et godt bud.' ],
		[ 'Hvor mange kopper kan en 0,5 liters elkedel koge?', 'Du kan koge cirka to kopper ad gangen, da en kop typisk er 2-2,5 dl. Til flere kopper skal du koge flere gange eller vælge en større kedel.' ],
		[ 'Kan jeg tage en elkedel med til udlandet?', 'Ja, men tjek spændingen. Wilfa TK-1000 kan regulere mellem 120 og 230 volt. Andre kedler er kun beregnet til 230 volt og kan blive ødelagt, hvis de tilsluttes en anden netspænding.' ],
		[ 'Er en lille elkedel mere energieffektiv?', 'Ja, når du kun skal bruge vand til en eller to kopper, bruger en lille kedel mindre strøm, fordi den ikke skal varme ekstra vand.' ],
		[ 'Er en lille elkedel god til kaffe?', 'Ja, til instant kaffe, stempelkande og filter. Vil du brygge pour over, er en model med svanehals som Wilfa WSPOK-1000B en fordel.' ],
		[ 'Hvordan afkalker jeg en lille elkedel?', 'Fyld den med vand og et afkalkningsmiddel i den mængde, producenten anbefaler, lad det virke, og skyl grundigt efter. Gentag, hvis kalken sidder fast.' ],
		[ 'Hvad betyder automatisk slukning på en elkedel?', 'Det betyder, at kedlen slukker af sig selv, når vandet har kogt, eller hvis den bliver tændt uden vand. Det er en vigtig sikkerhedsfunktion.' ],
		[ 'Hvilken elkedel er bedst til kontoret?', 'En lille og enkel model som Bodum Bistro på 0,5 liter er praktisk og fylder kun lidt. Den slukker af sig selv og er nem at løfte af basen.' ],
		[ 'Hvad er en svanehalset elkedel?', 'En elkedel med en lang, tynd tud, der giver en kontrolleret og langsom hældning. Den bruges især til pour over-kaffe, hvor vandet skal fordeles jævnt.' ],
		[ 'Kan jeg bruge en mini elkedel til nudler og suppe?', 'Ja, kedlen leverer kogende vand, som du kan hælde over nudler og instant-supper. Brug ikke kedlen til at koge andet end vand.' ],
	],
];
