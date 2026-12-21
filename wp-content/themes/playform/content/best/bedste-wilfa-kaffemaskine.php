<?php
/**
 * Ny købsguide 30. nov. 2026. Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-wilfa-kaffemaskine',
	'date'     => '2026-11-30 13:30:00',
	'keyword'  => 'Wilfa kaffemaskine',
	'title'    => 'Wilfa kaffemaskine: Vores bud på de 5 bedste',
	'excerpt'  => 'Zense, Performance eller en enkel Classic? Her er vores bud på de 5 bedste Wilfa-kaffemaskiner fra de butikker, vi samarbejder med – med glaskande eller termokande og skandinavisk design.',
	'more_cat' => 'filterkaffemaskine',
	'intro'    => <<<'HTML'
<p>Wilfa er et norsk mærke, der er kendt for rent skandinavisk design og filterkaffemaskiner, som er lavet til at brygge kaffe ved den rette temperatur. Mærket har flere serier, og det kan være svært at se forskel på dem, når du kigger på modelnumrene. Nogle er enkle og billige, andre har avanceret styring af brygningen.</p>
<p>Her er vores bud på de 5 bedste Wilfa-kaffemaskiner fra de butikker, vi samarbejder med. Du får en enkel hvid maskine i den lave ende, den designprisvindende Zense, en termoudgave af Zense Alux, den avancerede Performance med FlowControl og en stor termomaskine med plads til 1,25 liter. Under listen får du vejledning i, hvordan du vælger mellem serierne.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7044876022912',
			'eans'    => [ '7044876022912', '7044876022820' ],
			'price'   => 1199,
			'name'    => 'Wilfa Zense kaffemaskine',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Prisvindende filterkaffemaskine med moderne design og højteknologiske funktioner.',
			'why'     => <<<'HTML'
<p>Zense er Wilfas moderne bud på den daglige filterkaffemaskine. Den har vundet iF Design Award 2025, og det kan ses: Maskinen har et rent og enkelt udtryk, der passer i et moderne køkken, og samtidig bygger den på teknologi, der skal levere en god kop kaffe hver dag.</p>
<p>Den kombinerer moderne design med de funktioner, du forventer af en maskine i prisklassen over de helt basale modeller. Den fås i både hvid og sort. Hvis du vil have en Wilfa, der både ser godt ud og klarer hverdagen uden mange knapper, er Zense det sikre valg i feltet.</p>
HTML,
			'good'    => [ 'Dig, der går op i design', 'Daglig brug i en husstand' ],
			'less'    => [ 'Dig, der vil have den allerbilligste Wilfa' ],
		],
		[
			'ean'     => '7044876022653',
			'price'   => 1000,
			'name'    => 'Wilfa CM2 kaffemaskine',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Klassisk filterkaffemaskine, der på få sekunder når en bryggetemperatur på 92–96 grader og holder varmen stabil.',
			'why'     => <<<'HTML'
<p>CM2 er den billigste Wilfa i udvalget og en god indgang til mærket. Designet er klassisk og enkelt, og maskinen er lavet til at brygge hurtigt. Det gør den til et oplagt valg, hvis du vil have en Wilfa i køkkenet uden at betale for termokande eller avanceret styring.</p>
<p>Det vigtigste for smagen er på plads: Vandet når på få sekunder op på 92 til 96 grader, og varmen holdes stabil gennem brygningen. Det er det temperaturområde, der giver filterkaffe en ren og fyldig smag, så du får en god kande kaffe uden at skulle justere på noget.</p>
HTML,
			'good'    => [ 'Det lille budget', 'Dig, der vil have en enkel maskine' ],
			'less'    => [ 'Dig, der vil have termokande' ],
		],
		[
			'ean'     => '7044876022868',
			'price'   => 1899,
			'name'    => 'Wilfa Zense Alux Thermo',
			'role'    => 'Bedst med termokande',
			'reviews' => [],
			'verdict' => 'Zense-maskine, der brygger direkte i en isoleret termokande og holder kaffen varm over tid.',
			'why'     => <<<'HTML'
<p>Der er noget særligt ved kaffe, der holder den rette temperatur fra første kop til den sidste. Zense Alux Thermo brygger direkte i en isoleret termokande, som bevarer både varme og aroma over tid, så du slipper for en varmeplade, der brænder kaffen på.</p>
<p>Det er et godt valg, hvis du brygger en stor kande om morgenen og drikker af den hele formiddagen, eller hvis I er flere, der skal have kaffe på forskellige tidspunkter. Maskinen hører til Zense-serien, der er kendt for det rene design.</p>
HTML,
			'good'    => [ 'Dig, der drikker kaffe over flere timer', 'Familier og kontorer' ],
			'less'    => [ 'Dig, der leder efter den billigste løsning' ],
		],
		[
			'ean'     => '7044876022639',
			'price'   => 1899,
			'name'    => 'Wilfa Performance WSPL-3B',
			'role'    => 'Til den kræsne',
			'reviews' => [],
			'verdict' => 'Avanceret kaffemaskine med FlowControl, som tilpasser ekstraktionstiden efter mængden af kaffe.',
			'why'     => <<<'HTML'
<p>Performance er Wilfas topmodel til dig, der går op i kaffens smag. Med FlowControl justeres ekstraktionstiden automatisk i forhold til kaffemængden, så du får en optimal smag og aroma ved hver brygning, uanset om du brygger en kande eller et par kopper.</p>
<p>Den slags styring er gavnlig, hvis du ofte skifter mellem små og store mængder, fordi mange maskiner kun er bedst, når kanden er fuld. Den giver mest mening, hvis du virkelig vil have mere ud af din filterkaffe.</p>
HTML,
			'good'    => [ 'Kaffeentusiaster', 'Dig, der brygger varierende mængder' ],
			'less'    => [ 'Dig, der bare vil have en enkel maskine' ],
		],
		[
			'ean'     => '7044876022783',
			'price'   => 2299,
			'name'    => 'Wilfa CM9B-T125 termokaffemaskine',
			'role'    => 'Bedst til store kander',
			'reviews' => [],
			'verdict' => 'Termokaffemaskine til op til 10 kopper eller 1,25 liter, hvor dobbeltvægget kande holder kaffen varm i op til 3,5 timer.',
			'why'     => <<<'HTML'
<p>CM9B er en stilren termobrygger, der kan brygge op til 10 kopper eller 1,25 liter kaffe ad gangen. Termokanden har dobbelte vægge, der holder kaffen varm i op til 3,5 timer, så du kan brygge morgenkaffen og drikke den i fred og ro.</p>
<p>Det er den dyreste maskine på listen, men også den, der er bedst til længere møder og travle husstande, hvor kaffen skal holde sig varm uden varmeplade. Den fås i mat sort. Har du plads til en maskine i denne størrelse, får du en praktisk og holdbar løsning til familien eller kontoret.</p>
HTML,
			'good'    => [ 'Kontorer og store husstande', 'Dig, der brygger en gang om morgenen' ],
			'less'    => [ 'Dig, der kun drikker en kop ad gangen' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige Wilfa kaffemaskine</h2>
<p>Wilfa laver filterkaffemaskiner i flere serier, og forskellen ligger i design, kande og styring. Du kan se hele udvalget i kategorien <a href="/kaffemaskiner/filterkaffemaskine/">filterkaffemaskiner</a>, og vil du sammenligne med andre mærker, kan du læse vores guide til den <a href="/bedste-filterkaffemaskine/">bedste filterkaffemaskine</a>.</p>
<h3>Zense, Performance og de enkle modeller</h3>
<p>Zense er mærkets designserie og passer til dig, der vil have en maskine, der ser godt ud i køkkenet. Alux-modellerne har aluminiumsdesign. Performance er til kaffeentusiaster, der vil have mere kontrol over brygningen, og de enkle modeller som CM2 er til dig, der vil have en god Wilfa til en lavere pris.</p>
<h2>Bryggetemperatur og ekstraktion</h2>
<p>Filterkaffe smager bedst, når vandet er varmt nok til at trække smagen ud af kaffen, men ikke så varmt, at den bliver bitter. Flere af Wilfas maskiner holder en bryggetemperatur på 92 til 96 grader, og det er netop det område, man ofte anbefaler til filterkaffe.</p>
<h2>Glaskande eller termokande</h2>
<p>En glaskande står på en varmeplade, som holder kaffen varm, men kaffen kan blive bitter, hvis den står i lang tid. En termokande holder temperaturen uden varmeplade og bevarer smagen bedre over tid. Kigger du især på kander, kan du se vores guide til den <a href="/bedste-termokande/">bedste termokande</a>.</p>
<h2>Kaffekværn og kaffebønner</h2>
<p>Selv den bedste maskine kan ikke redde gammel, formalet kaffe. Køber du hele bønner og maler dem lige før brygning, får du mere aroma i koppen. Vi har samlet vores bud i guiden til den <a href="/bedste-kaffekvaern/">bedste kaffekværn</a>. Brug en målt mængde kaffe pr. liter vand, så resultatet bliver ensartet fra gang til gang.</p>
<h2>Vedligehold</h2>
<p>Afkalk maskinen jævnligt, især hvis du bor i et område med hårdt vand. Vi har samlet vores bud i guiden til det <a href="/bedste-afkalkningsmiddel/">bedste afkalkningsmiddel</a>. Skyl kanden og filterholderen efter hver brug, så kaffeolierne ikke giver en harsk smag.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste Wilfa kaffemaskine?', 'Wilfa Zense er et godt samlet valg, fordi den kombinerer prisvindende design med moderne funktioner. Er du på budget, er CM2 et godt alternativ, og vil du have termokande, er Zense Alux Thermo oplagt.' ],
		[ 'Hvad er forskellen på Wilfa Zense og Performance?', 'Zense er mærkets designserie til hverdagsbrug. Performance har FlowControl, som justerer ekstraktionstiden efter kaffemængden, og er til dig, der går op i smagen.' ],
		[ 'Er Wilfa kaffemaskiner gode?', 'Wilfa er et norsk mærke med skandinavisk design, og flere af maskinerne holder en bryggetemperatur på 92 til 96 grader, hvilket er det område, der ofte anbefales til filterkaffe.' ],
		[ 'Skal jeg vælge Wilfa med glaskande eller termokande?', 'Termokande er bedst, hvis du drikker kaffen over flere timer, fordi den holder varmen uden varmeplade. Glaskande er fint, hvis kaffen drikkes hurtigt.' ],
		[ 'Hvor længe holder kaffen sig varm i Wilfa CM9B?', 'Termokanden på CM9B har dobbeltvægge og holder kaffen varm i op til 3,5 timer.' ],
		[ 'Hvor meget kaffe kan en Wilfa kaffemaskine brygge?', 'Det afhænger af modellen. CM9B kan brygge op til 10 kopper eller 1,25 liter ad gangen.' ],
		[ 'Hvad betyder FlowControl på en Wilfa?', 'FlowControl justerer automatisk ekstraktionstiden efter mængden af kaffe, så smagen er optimal, uanset om du brygger en lille eller stor mængde.' ],
		[ 'Hvilken Wilfa er billigst?', 'Wilfa CM2 er den billigste i denne guide.' ],
		[ 'Hvor tit skal en Wilfa kaffemaskine afkalkes?', 'Det afhænger af vandets hårdhed og hvor meget du brygger. Afkalk, når bryggetiden bliver længere, eller kaffen bliver lunken.' ],
	],
];
