# Projectlogboek – Vinyl Playback Tracker

Gemaakt door: Jona van der Wal · Docent: Glenn

In dit logboek houd ik per week bij wat ik heb gedaan, hoe het ging, waar ik tegenaan liep en hoe ik dat heb opgelost. Ook de afspraken met mijn docent staan erin. De nummers tussen haakjes zijn de taaknummers uit de backlog (`docs/02-projectplan/backlog.csv`) en van het takenbord. De gesprekken zelf staan uitgebreider in de overleglog (`docs/logs/overleglog.md`).

---

## Week 1 – Intake en projectplan

**Gedaan**
- Intakegesprek voorbereid met vragen per onderwerp, het gesprek gevoerd en een verslag gemaakt (1).
- Projectplan geschreven: eisen met prioriteit, taken met uren, planning per week en risico's (2).
- Takenbord en backlog ingericht op GitHub Projects (3) en de overleglog opgezet (4).

**Afspraken met mijn docent (intakegesprek)**
- Welke statistieken ik maak, mag ik zelf kiezen; het moeten er minstens twee zijn.
- Een beheerderspaneel is niet nodig; gebruikers moeten alleen een account kunnen aanmaken.
- Testen is een vast onderdeel van het project. Goede tests van de API-koppeling leveren extra punten op.
- Ik houd elke week een backlog met prioriteiten bij.
- Ik mag AI gebruiken, zolang ik alles zelf begrijp en kan uitleggen.

**Hoe ging het / waar liep ik tegenaan**
- Bij de voorbereiding begreep ik eerst niet waarom het koppelen van een nummer aan een plaat lastig is ("een nummer is toch de plaat?"). Uitgezocht: hetzelfde nummer kan op meerdere platen staan (album, single, verzamelalbum), en Audd.io herkent alleen het nummer. Dit werd een belangrijke ontwerpkeuze in week 2.
- De opdracht ging uit van 8 weken, maar wij hebben er minder. Ik heb de planning daarom eerst teruggebracht naar 6 weken.
- Ik wilde het takenbord automatisch vullen, maar de GitHub CLI stond niet op mijn computer. Die heb ik geïnstalleerd en ik heb ingelogd met toegang tot Projects. Daarna stonden alle taken in één keer op het bord.
- Na feedback heb ik de datum en het onderdeel "Akkoord" uit het projectplan gehaald.

**Resultaat:** het projectplan is akkoord.

---

## Week 2 – Ontwerp en testplan

**Gedaan**
- Functioneel ontwerp: wireframes (5), use case diagram (6) en activiteitendiagram (7).
- Technisch ontwerp: ERD en klassendiagram (8), de koppeling met Audd.io (9), twee manieren om een nummer aan een plaat te koppelen (10) en het hoofdstuk privacy en beveiliging (11).
- Testplan met een testscenario per eis (12).
- Laravel-project opgezet (13) en de Git-repository op GitHub, met een branch per taak (14).

**Afspraken met mijn docent**
- De API van Audd.io mag ik lokaal nabootsen, zodat ik kan controleren of ik het juiste antwoord terugkrijg en of er een foutmelding komt als dat niet zo is.
- De API-sleutel regel ik zelf (gratis versie). Die gebruik ik pas aan het einde.

**Keuzes die ik heb gemaakt**
- Statistieken: meest gedraaide platen en favoriete artiesten.
- Nummer koppelen aan plaat: automatisch als er precies één plaat past, anders kiest de gebruiker (alternatief C in het technisch ontwerp).
- Bestanden: mp3, wav en m4a tot 10 MB; het fragment wordt na de herkenning niet bewaard (AVG en auteursrecht).
- Database: SQLite.

**Hoe ging het / waar liep ik tegenaan**
- Laravel levert standaard twee instructiebestanden voor AI-assistenten mee (`AGENTS.md` en `CLAUDE.md`). Die bevatten alleen algemene Laravel-instructies en heb ik toen verwijderd. In week 5 heb ik ze teruggezet met informatie over mijn eigen project (zie week 5).

**Resultaat:** functioneel ontwerp, technisch ontwerp en testplan zijn akkoord.

*Achteraf (week 6):* het projectplan heb ik op tijd laten goedkeuren, maar het functioneel ontwerp, het technisch ontwerp en de wireframes te laat. Dat was feedback van mijn docent, aan mij en aan de andere studenten.

---

## Week 3 – Koppeling met Audd.io

**Gedaan**
- Een stub van Audd.io gebouwd met vaste antwoorden voor vier situaties: herkend, geen match, fout en niet bereikbaar (15).
- De response van Audd.io verwerkt in de code (`AuddClient` en `RecognitionResult`) (16).
- Tests met een mock van Audd.io voor alle soorten antwoorden (17).
- Testscript `php artisan audd:test` waarmee ik één fragment naar Audd.io (of de stub) stuur (18).
- Feedback van mijn docent verwerkt (19) en de projectdocumenten als PDF op GitHub gezet (20).

**Afspraken met mijn docent**
- Gebruik de juiste benamingen: niet "nep-versie" maar **stub** (vervanger met vaste antwoorden) en **mock** (vervanger die ook controleert hoe hij is aangeroepen). Ik heb dit aangepast in alle documenten én in de code (`AuddStub`, `AUDD_STUB`).

**Hoe ging het / waar liep ik tegenaan**
- De eerste tests faalden met "Failed to open stream": het tijdelijke testbestand werd door PHP al opgeruimd voordat de test het las. Opgelost door het bestand te bewaren zolang de test loopt.
- Het takenbord liet eerst een tabel zien in plaats van kolommen. In GitHub Projects moet je de weergave zelf op "Board" zetten.

---

## Week 4 – Ziek

Ik ben deze week ziek geweest. Ik heb niet aan het project gewerkt en er was geen overleg. Mijn docent weet hiervan.

---

## Week 5 – Herplanning en bouwen

**Gedaan**
- Herplanning gemaakt (`herplanning.pdf`): het project eindigt in week 6. F9 (plaat toevoegen vanuit het resultaat) en F10 (luistergeschiedenis) gaan van Zou moeten naar Kan: alleen als er tijd over is.
- Database: tabellen en models voor platen en luistermomenten, met testdata (21).
- Registreren en inloggen met Laravel Breeze (22).
- Toegangsregels: gebruikers zien alleen hun eigen platen (23).
- Platen toevoegen, bekijken, aanpassen, verwijderen en zoeken, met Nederlandse foutmeldingen (24).
- Tests voor accounts en platenbeheer (25).
- Upload-scherm met controle op bestandstype en grootte (26), gekoppeld aan Audd.io via de stub (27).
- Het herkende nummer gekoppeld aan een plaat uit de collectie met de `RecordMatcher` (29). Titels en artiesten worden eerst schoongemaakt, zodat "Thriller (Remastered)" ook past bij "Thriller".
- Resultaatscherm gemaakt (28) en het luistermoment wordt opgeslagen (30): automatisch als er precies één plaat past. Passen er meerdere, dan kiest de gebruiker de juiste plaat.
- Foutmeldingen afgerond: geen match, ongeldig of te groot bestand, plaat niet in de collectie en Audd.io niet bereikbaar (31).
- Het fragment wordt na de herkenning altijd verwijderd, ook als de herkenning mislukt (32).
- Tests voor upload, koppeling en luistermoment (33).
- De hele app in het Nederlands gezet: de schermen voor inloggen, registreren en het profiel, de foutmeldingen en de foutpagina's (`lang/nl`). Op het inlogscherm staat nu ook een link om een account aan te maken.
- Documentatie bijgewerkt naar wat er echt gebouwd is: technisch ontwerp en testplan versie 2, met de wijzigingen en de reden erbij.
- Repository en takenbord openbaar gemaakt, zodat mijn docent ze kan bekijken.
- `CLAUDE.md` en `AGENTS.md` toegevoegd met de context van mijn project: doel, stand van zaken, afspraken met mijn docent, werkwijze, techniek en commando's. Zo weet een AI-assistent in een nieuwe chat meteen waar het project over gaat.
- De scripts voor de PDF's, de backlog en het takenbord in de map `tools/` gezet, zodat ze in de repository staan en niet kwijt kunnen raken.
- Een projectlogboek gemaakt (dit document) en de afspraken met mijn docent erin gezet.

**Afspraken met mijn docent**
- `AGENTS.md` en `CLAUDE.md` mogen in het project staan. Ze zijn belangrijk om een nieuwe chat met een AI-assistent meteen de juiste context te geven.
- We hebben vooral besproken hoe ik AI goed kan aansturen. Het belangrijkste advies: laat de AI vragen aan mij stellen over het project. Dat staat nu als vaste regel in `CLAUDE.md`.

**Hoe ging het / waar liep ik tegenaan**
- **Ziekteweek:** het werk van week 4 en 5 moest samen in week 5. Opgelost met de herplanning en door minder belangrijke eisen naar Kan te zetten.
- **CSS bouwen geblokkeerd:** Breeze gebruikt Tailwind, en dat moet gebouwd worden met Vite. Windows blokkeerde een onderdeel van Vite ("Dit bestand is geblokkeerd door een beleid voor toepassingsbeheer"). Daardoor gaf de website een foutmelding (Vite manifest not found). Opgelost door Tailwind en Alpine.js via een CDN te laden. Nu is er geen build-stap meer nodig om de app te bekijken.
- **Tests faalden na het installeren van Breeze:** om dezelfde reden (geen gebouwde CSS). Opgelost met `withoutVite()` in de tests, want de tests hebben de opmaak niet nodig.
- **Uploads mislukten op de lokale server:** alle tests slaagden, maar met een echte wav van 20 seconden (3,5 MB) ging het mis. Er waren twee oorzaken. PHP laat standaard maar 2 MB toe, en `php artisan serve` gaf de tijdelijke map van Windows niet door aan de webserver. Opgelost met `php/uploads.ini` en een aanpassing in `AppServiceProvider`. Hiervan heb ik geleerd dat tests met een nagemaakt bestand niet alles vinden; je moet het ook echt uitproberen.
- **Keuze testen zonder album:** de stub gaf altijd een album terug, dus het scherm waarop je zelf een plaat kiest kon ik niet bekijken. Opgelost met een extra stub-scenario `no_album`.
- **Engelse schermen:** Laravel Breeze levert de schermen voor accounts in het Engels, terwijl in mijn testplan Nederlandse meldingen staan. Opgelost met taalbestanden in `lang/nl`: zo hoef ik de code van Laravel en Breeze zelf niet aan te passen. Mijn eigen schermen zijn direct in het Nederlands geschreven, omdat de app maar één taal heeft. Een test controleert dat elke tekst in de schermen een vertaling heeft.
- De standaard voorbeeldtest van Laravel verwachtte een welkomstpagina op `/`. Die stuurt nu door naar Mijn collectie, dus ik heb die test vervangen door een eigen test voor de doorverwijzing.

**Stand:** 108 tests slagen. Alle bouwtaken van week 5 zijn af (taak 21 tot en met 33).

**Nog te doen deze week:** de tussentijdse demo (34).

---

## Week 6 – Statistieken en afronding

**Gedaan**
- Pagina Statistieken gemaakt, met een link in het menu: de top 5 meest gedraaide platen als staafjes (35) en de top 5 favoriete artiesten (36). Met elf tests, ook om te controleren dat je alleen je eigen gegevens ziet.
- Het Laravel-logo vervangen door een eigen logo: een getekende vinylplaat met de naam "Vinyl Playback", zoals in mijn wireframes.
- De wireframes vergeleken met de gebouwde schermen, en versie 2 van het functioneel ontwerp gemaakt met alle verschillen en de reden erbij.
- Handmatig getest volgens het testplan (38): alle 23 scenario's met een H, in Google Chrome. Alle tests zijn geslaagd. De resultaten, met datum en schermafbeeldingen, staan in `docs/04-testen/handmatige-tests.md`. 17 tests heb ik zelf gedaan; de 6 tests met de stub-scenario's heeft de AI-assistent op mijn verzoek uitgevoerd.
- Peer review (37) met Arend Zaag. Ik heb zijn app SportConnect uitgeprobeerd en zijn code beoordeeld met de checklist uit de hulpbronnen (`docs/07-reflectie/peer-review-gegeven.md`). De AI-assistent heeft de code met mij doorgenomen en een paar controles in de browser gedaan. Arend heeft mijn app beoordeeld (`docs/07-reflectie/peer-review-ontvangen.md`). Op 15-12-2026 hebben we de reviews besproken.
- Naar aanleiding van de review van Arend installatiestappen in de README gezet.
- De opmaak van de app vernieuwd: een huisstijl in het blauw van het logo, met een donkere menubalk, blauwe knoppen en een donkerblauw inlogscherm. Alleen kleuren en vormen, de werking is gelijk gebleven. Vastgelegd in hoofdstuk 8 van het functioneel ontwerp.
- Testrapport geschreven (39): alle scenario's uit het testplan met het resultaat en een conclusie per functionaliteit (`docs/04-testen/testrapport.md`).
- Verbeterdocument geschreven (40): vier verbeterpunten uit het testrapport en de peer review, met een planning (`docs/05-verbetervoorstellen/verbeterdocument.md`). Dit bespreek ik nog met mijn docent.
- Eindpresentatie voorbereid (44): dia's en sprekersnotities met een demoscript (`docs/06-presentatie`).
- Gesprek met mijn docent over de presentatie: die gaat vooral over het verloop van het proces, van begin tot einde, en de keuzes die ik heb gemaakt. Ik heb de dia's daarom omgebouwd tot een tijdlijn per week. Feedback: het projectplan was op tijd goedgekeurd, maar de ontwerpen en wireframes heb ik te laat laten goedkeuren.

**Keuzes die ik heb gemaakt**
- Ook bij de artiesten een top 5, net als bij de platen.
- Ik tel op de artiest van mijn eigen plaat, en verschillende schrijfwijzen ("Beatles" en "The Beatles") tellen samen.
- Bij een gelijk aantal staan platen en artiesten op alfabet.
- Huisstijl: ik heb één kleurenpalet ("brand") gemaakt op basis van het blauw van mijn logo, en alleen de gedeelde onderdelen aangepast (knoppen, menu, invoervelden). Zo verandert elk scherm mee en is de kans op fouten klein, vlak voor de presentatie.
- Ik pas de wireframes niet achteraf aan, maar leg de afwijkingen vast. Zo blijft het goedgekeurde ontwerp bewaard.
- Het sleepvak bij het uploaden bouw ik nu niet: testen, de peer review en het testrapport gaan voor. Het is een idee voor het verbeterdocument.

**Hoe ging het / waar liep ik tegenaan**
- Met de naam naast het logo en een extra link paste het menu niet meer op een scherm van ongeveer 650 pixels breed: de teksten braken af over twee regels. Opgelost door op die breedte alleen het logo te tonen. Dit zag ik pas in de browser, niet in de tests.

- **Geen fragment op school:** de uploadtests kon ik eerst niet doen. Opgelost door ze later te doen. Voor de meeste uploadtests is elk geluidsbestand goed, want de stub luistert niet naar het geluid.
- **Elk fragment gaf hetzelfde antwoord:** dat vond ik eerst vreemd. De stub kijkt niet naar het fragment, maar naar de regel `AUDD_STUB_SCENARIO` in `.env`. Het omzetten daarvan vond ik lastig, dus die zes tests heeft de AI-assistent uitgevoerd. Dat staat ook zo in de testlijst.
- **Bevinding:** na de herkenning opent Plaat toevoegen een leeg formulier. Dat klopt met het ontwerp (F9 is niet gebouwd), maar ik wil dat titel, artiest en jaar al zijn ingevuld. Dit komt in het verbeterdocument.
- **Zijn app starten:** bij `composer setup` mislukte `npm run build` door dezelfde blokkade van Windows als in week 5. De rest van de installatie was wel gelukt, dus ik kon gewoon verder.
- **Feedback van Arend:** hij moest eerst zelf een `.env` aanmaken, omdat er geen installatiestappen in mijn README stonden. Opgelost door ze toe te voegen. Zijn andere punten (leeg formulier na de herkenning, sleepvak) had ik zelf al gevonden of genoteerd; die komen in het verbeterdocument.
- GitHub toont bij mijn commits de naam van mijn tweede account (jonavdwal), omdat mijn e-mailadres daarbij hoort. In Git staan ze op naam van JonavanderWal. Ik laat dit zo, want beide accounts zijn van mij.

**Stand:** 119 tests slagen, alle 23 handmatige tests zijn geslaagd. De peer review, het testrapport, het verbeterdocument en de presentatie zijn af.

---

## Keuzes die ik moet kunnen uitleggen

Korte antwoorden op vragen over mijn keuzes, als voorbereiding op de demo en de eindpresentatie. Meer uitleg staat in het technisch ontwerp (TO) en het functioneel ontwerp (FO).

| Vraag | Mijn antwoord | Meer |
|---|---|---|
| Waarom is een nummer niet hetzelfde als een plaat? | Audd.io herkent alleen het nummer, en dat kan op meerdere platen staan. Daarom zoek ik op artiest én album. Past er precies één plaat, dan sla ik het op. Passen er meer, dan kiest de gebruiker. | TO 6 |
| Wat is het verschil tussen een stub en een mock? | Een stub geeft vaste antwoorden terug. Een mock controleert ook of hij goed is aangeroepen. De app gebruikt de stub; in de tests gebruik ik allebei. | TO 5.4 |
| Waarom staan sommige teksten in een taalbestand en andere niet? | De teksten van Laravel en Breeze vertaal ik met taalbestanden, omdat ik de code in `vendor` niet mag aanpassen. Mijn eigen schermen zijn direct in het Nederlands, omdat de app maar één taal heeft. | TO 8.1 |
| Waarom Tailwind via een CDN? | Windows blokkeerde een onderdeel van Vite. Met een CDN is er geen build-stap nodig, maar wel internet. | TO 8 |
| Hoe zorg je dat iemand alleen zijn eigen platen ziet? | Ik haal platen altijd op via de ingelogde gebruiker, en de `RecordPolicy` geeft een 403 bij de plaat van een ander. | TO 7.2 |
| Waarom bewaar je het fragment niet? | Dat is niet nodig, en muziek is auteursrechtelijk beschermd. Het bestand wordt altijd verwijderd, ook als de herkenning mislukt. | TO 7.5 |
| Waarom sla je het resultaat op in de sessie? | Dan kan de gebruiker een plaat kiezen zonder opnieuw te uploaden, en levert verversen geen dubbel luistermoment op. | TO 8 |
| Waarom SQLite? | De database is één bestand en hoeft niet ingesteld te worden. Dat is genoeg voor deze app. | TO 2 |
| Hoe bereken je de statistieken? | De database telt per plaat de luistermomenten van de ingelogde gebruiker. Daarna tel ik de platen van dezelfde artiest bij elkaar op. Ik sla de uitkomst niet op, dus hij klopt altijd. | TO 8.2 |
| Waarom tellen "Beatles" en "The Beatles" samen? | Het is dezelfde artiest. Ik gebruik dezelfde regels als bij het koppelen van een nummer, zodat ze maar op één plek staan. | TO 8.2 |
| Waarom geen grafiekbibliotheek voor de staafjes? | Een staafje is een blokje met een breedte in procenten. Dat kan met gewone HTML, dus extra JavaScript is niet nodig. | TO 8.2 |
| Waarom geeft elk fragment hetzelfde antwoord tijdens het testen? | De stub luistert niet naar het geluid. Hij geeft het vaste antwoord dat bij `AUDD_STUB_SCENARIO` in `.env` hoort. Zo kan ik elke situatie testen zonder de echte Audd.io. | TO 5.4 |
| Waarom ziet de app er soms anders uit dan de wireframes? | De wireframes zijn het goedgekeurde ontwerp vooraf. Tijdens het bouwen heb ik een paar dingen bewust anders gedaan. Die staan in een lijst met de reden erbij. | FO 8 |
| Hoe werk je met branches in Git? | Voor elke taak maak ik een nieuwe branch vanaf `main`, bijvoorbeeld `feature/statistieken` of `docs/testrapport`. Daarin doe ik het werk en de commits. Als de taak af is en alle tests slagen, merge ik de branch op mijn laptop in `main` met `git merge --no-ff`. Daarna push ik `main` en de branch naar GitHub. Door `--no-ff` komt er altijd een merge-commit, zodat je in de geschiedenis ziet welke commits bij één taak horen. Ik gebruik geen pull requests, omdat ik alleen werk; de branches blijven op GitHub staan, zodat mijn docent per taak kan zien wat ik deed. Alleen de allereerste commit van week 1 staat direct op `main`, omdat de repository toen nog werd opgezet. | Git-geschiedenis |
