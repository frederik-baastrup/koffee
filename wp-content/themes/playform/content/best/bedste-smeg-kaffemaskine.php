<?php
/**
 * Ny købsguide (30. nov. 2026). Fakta om produkterne kommer kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-smeg-kaffemaskine',
	'date'     => '2026-11-30 12:00:00',
	'keyword'  => 'Smeg kaffemaskine',
	'title'    => 'Smeg kaffemaskine: Vores bud på de 4 bedste',
	'excerpt'  => 'Smeg kaffemaskinen med 50\'er-design er blevet et fast indslag i mange køkkener. Her er vores bud på de 4 bedste Smeg kaffemaskiner – fra den klassiske filtermaskine i mange farver til Porsche-udgaven, der maler bønnerne selv.',
	'more_cat' => 'kaffemaskiner',
	'intro'    => <<<'HTML'
<p>Smeg er kendt for køkkenapparater, der ser ud, som om de kom ud af en amerikansk diner fra 1950'erne. Filterkaffemaskinen er ingen undtagelse: Den har runde linjer, blanke flader og en farvepalet, der gør den til et pynteobjekt på køkkenbordet, selv når den ikke er i brug. Men den er mere end en dekoration. Den brygger op til 10 kopper ad gangen og har både display, ur og timer.</p>
<p>Her er vores bud på de 4 bedste Smeg kaffemaskiner fra de butikker, vi samarbejder med. Der er ikke mange modeller at vælge imellem, og det er en fordel: Det handler især om farve, om hvor meget du vil kunne indstille, og om du vil gå helt til tops med en bean-to-cup-maskine. Nederst gennemgår vi, hvad du får med en Smeg, og hvornår en anden maskine er et bedre valg.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8017709280512',
			'eans'    => [ '8017709280512', '8017709280529', '8017709280536', '8017709280550', '8017709344405', '8017709280543', '8017709280505', '8017709302993', '8017709280499' ],
			'price'   => 1395,
			'name'    => 'Smeg Retro kaffemaskine DCF02',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Smegs retro-filtermaskine i 50\'er-stil, som brygger op til 10 kopper, har LED-display med ur, timer og autosluk efter 40 minutter.',
			'why'     => <<<'HTML'
<p>DCF02 er den Smeg kaffemaskine, de fleste tænker på. Den har retrodesign i 50'er-stil og brygger op til 10 kopper ad gangen. Det store LED-display viser tid, og maskinen har en timer med auto-start, så du kan sætte den til at brygge, mens du stadig sover, og vågne op til duften af friskbrygget kaffe.</p>
<p>Anti-dryp-funktionen gør, at du kan tage kanden ud midt i bryggingen og skænke en kop, og autosluk efter 40 minutter slukker maskinen af sig selv. Der følger et genanvendeligt kaffefilter med, og de skridsikre fødder holder maskinen på plads. Effekten er 1050 W. Maskinen fås i mange farver, blandt andet hvid, creme, rød, rosa, pastelblå, pastelgrøn og stormblå.</p>
HTML,
			'good'    => [ 'Dig, der vil have design på køkkenbordet', 'Familien, der drikker filterkaffe hver morgen' ],
			'less'    => [ 'Dig, der vil have kaffen varm i timevis uden varmeplade' ],
		],
		[
			'ean'     => '8017709329419',
			'price'   => 1995,
			'name'    => 'Smeg kaffemaskine, matsort',
			'role'    => 'Bedst med smagsindstilling',
			'reviews' => [],
			'verdict' => 'Matsort retromaskine til op til 10 kopper med display, automatisk start og indstilling af smagsintensitet.',
			'why'     => <<<'HTML'
<p>Den matsorte udgave giver Smeg et mere afdæmpet og moderne udtryk end de klassiske pastelfarver. Retroformerne er de samme, men den matte overflade passer bedre ind i et køkken i mørke toner eller i stål og træ.</p>
<p>Maskinen kan brygge op til 10 kopper og har et indbygget display, automatisk startfunktion og indstillinger for smagsintensitet. Det sidste er en rar detalje: Du kan vælge, om kaffen skal være mildere eller kraftigere, uden at skulle ændre på mængden af kaffe. Det passer til dig, der gerne vil kunne justere kaffen efter dagens humør.</p>
HTML,
			'good'    => [ 'Mørke og moderne køkkener', 'Dig, der vil kunne justere styrken' ],
			'less'    => [ 'Dig, der vil have en farverig retromaskine' ],
		],
		[
			'ean'     => '8017709362126',
			'price'   => 1995,
			'name'    => 'Smeg kaffemaskine, moonlight',
			'role'    => 'Bedst i blød farve',
			'reviews' => [],
			'verdict' => 'Retromaskine i den bløde Moonlight-farve med afrundede former, der giver køkkenet et roligt og harmonisk udtryk.',
			'why'     => <<<'HTML'
<p>Moonlight-farven er blød og afdæmpet og et godt valg, hvis du synes, at de kraftige retrofarver bliver for meget. De afrundede former fra Smegs retro-linje er de samme, men farven gør, at maskinen falder mere ind i bakgrunden og passer til både lyse og neutrale køkkener.</p>
<p>Maskinen forener klassisk design med moderne funktioner, så dagen kan begynde med friskbrygget kaffe efter dine egne præferencer. Den er et godt valg som gave til en, der har et køkken i rolige farver, og som gerne vil have noget, der er pænt at se på, uden at det råber for højt.</p>
HTML,
			'good'    => [ 'Lyse og neutrale køkkener', 'Gaven til den, der holder af ro i indretningen' ],
			'less'    => [ 'Dig, der leder efter den billigste Smeg' ],
		],
		[
			'ean'     => '8017709355692',
			'price'   => 9995,
			'name'    => 'Smeg Porsche Limited Edition kaffemaskine 1,4 l, Salzburg Red',
			'role'    => 'Mest eksklusive',
			'reviews' => [],
			'verdict' => 'Eksklusiv bean-to-cup-maskine på 1,4 liter, skabt i samarbejde med Porsche og inspireret af racerbilen 917 KH Salzburg.',
			'why'     => <<<'HTML'
<p>Når Smeg og Porsche samarbejder, bliver resultatet en maskine, der er helt anderledes end retro-filtermaskinerne. Det er en bean-to-cup-maskine, hvilket betyder, at den maler de hele bønner og brygger kaffen i ét. Designet er inspireret af den legendariske Porsche 917 KH i Salzburg Red-farven.</p>
<p>Det er en limited edition og dermed en maskine til samleren eller til dig, der vil have den ekstra detalje i køkkenet. Prisen er langt højere end de øvrige Smeg-maskiner, så det er en maskine, du vælger, fordi du kan lide Porsche og designet, og ikke fordi det er den nemmeste vej til en kop kaffe.</p>
HTML,
			'good'    => [ 'Samleren og Porsche-entusiasten', 'Dig, der vil have friskmalet kaffe i én maskine' ],
			'less'    => [ 'Det mindre budget', 'Dig, der bare vil have en kande filterkaffe' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige Smeg kaffemaskine</h2>
<p>De fleste Smeg kaffemaskiner er filterkaffemaskiner i retro-stil, og forskellene ligger mest i farve og lidt i funktioner. Se alle <a href="/kaffemaskiner/">kaffemaskiner</a> med aktuelle priser, eller læs vores guide til de <a href="/bedste-filterkaffemaskine/">bedste filterkaffemaskiner</a> og de <a href="/bedste-kaffemaskine/">bedste kaffemaskiner</a> i flere mærker.</p>
<h2>Design og farve</h2>
<p>Designet er hele pointen med en Smeg. Maskinen står fremme på køkkenbordet, og derfor betyder farven mere end ved en maskine, der står bag en låge. Vælg en farve, der passer til resten af dine apparater: Hvid og creme er de mest neutrale, matsort er moderne, og pastelfarverne giver et legende præg. Hvis du allerede har en Smeg elkedel eller brødrister, kan du vælge samme farve for et samlet udtryk.</p>
<h2>Funktioner du får</h2>
<p>De retro-filtermaskiner, vi har med her, brygger op til 10 kopper, har display med ur og timer og slukker af sig selv efter 40 minutter. Der er anti-dryp, så du kan skænke midt i bryggingen, og et genanvendeligt filter, så du ikke altid skal købe papirfiltre. Vil du helst have en kande, der holder kaffen varm uden strøm, så se vores guide til <a href="/kaffemaskine-med-termokande/">kaffemaskine med termokande</a>.</p>
<h2>Smeg eller en anden filtermaskine</h2>
<p>En Smeg er et designvalg. Hvis det vigtigste for dig er selve bryggningen frem for udseendet, kan en dedikeret kaffebrygger som en <a href="/bedste-moccamaster/">Moccamaster</a> være et bedre køb. Hvis det vigtigste er, at maskinen ser godt ud, og at den gør det, den skal, er en Smeg et oplagt valg. Drikker du ofte espresso og mælkedrikke, kan du læse om <a href="/espressomaskiner/">espressomaskiner</a> i stedet.</p>
<h2>Pleje og afkalkning</h2>
<p>Alle kaffemaskiner skal afkalkes, og det gælder også en Smeg. Hvor ofte afhænger af, hvor hårdt vandet er, og hvor meget du brygger. Skyl kanden og filteret efter hver brug, og afkalk med et middel, der er lavet til kaffemaskiner. Du finder midler og tilbehør under <a href="/baristaudstyr/afkalkning/">afkalkning</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvad koster en Smeg kaffemaskine?', 'De klassiske retro-filtermaskiner ligger i den lavere ende, mens bean-to-cup-modellen fra Porsche-samarbejdet koster mange gange så meget. Se aktuelle priser hos butikkerne ovenfor.' ],
		[ 'Hvor mange kopper brygger en Smeg kaffemaskine?', 'Smegs retro-filtermaskiner brygger op til 10 kopper ad gangen.' ],
		[ 'Har Smeg kaffemaskinen timer?', 'Ja, den har en timer med auto-start, så du kan sætte den til at brygge på et bestemt tidspunkt, for eksempel om morgenen.' ],
		[ 'Slukker en Smeg kaffemaskine af sig selv?', 'Ja, retro-filtermaskinen har autosluk efter 40 minutter, så varmepladen ikke bliver ved med at køre.' ],
		[ 'Skal jeg bruge papirfiltre til en Smeg?', 'Der følger et genanvendeligt kaffefilter med maskinen, så du kan bruge det i stedet for papirfiltre.' ],
		[ 'Hvilke farver findes Smeg kaffemaskinen i?', 'Retro-filtermaskinen fås blandt andet i hvid, creme, rød, rosa, pastelblå, pastelgrøn, stormblå og sort, og der findes også en matsort og en Moonlight-udgave.' ],
		[ 'Er en Smeg kaffemaskine god til filterkaffe?', 'Ja, den er lavet til filterkaffe og brygger en hel kande ad gangen. Den er især et valg for dig, der vil have design og praktiske funktioner som timer og display.' ],
		[ 'Hvad er forskellen på en Smeg og en Moccamaster?', 'Smeg er et designvalg med retro-udtryk og display, mens Moccamaster er kendt for en hurtig bryggetid og et enkelt design. Begge brygger filterkaffe.' ],
		[ 'Findes der en Smeg med kværn?', 'Ja, Smeg x Porsche Limited Edition er en bean-to-cup-maskine, som maler bønnerne og brygger kaffen. Den er dog langt dyrere end retro-filtermaskinerne.' ],
	],
];
