# Projectplan Vinyl Playback Tracker

Gemaakt door: Jona van der Wal · Docent: Glenn · Versie 2 (na herplanning)

## 1. Over de app

Vinyl Playback Tracker is een webapp voor muziekliefhebbers en is gericht op mensen die vinylplaten verzamelen en ook echt draaien. Met de app houd je bij welke platen je draait. Je uploadt een kort geluidsfragment van de plaat die op dat moment speelt. De app herkent het nummer via Audd.io, zoekt de juiste plaat in je eigen collectie en slaat een luistermoment op. Zo zie je welke platen je het vaakst draait en hoe je luistert.

Ik bouw deze app alleen, in 6 weken, als proefexamen. Daarna lever ik hem op aan mijn docent. In dit projectplan beschrijf ik wat de app moet kunnen, welke taken ik daarvoor doe, hoeveel tijd ik daarvoor nodig heb en welke risico’s ik zie.

## 2. Uitgangspunten

- Ik bouw de app in Laravel (PHP), met Blade en Tailwind voor de schermen.
- Database: SQLite. Dat is eenvoudig op te zetten en genoeg voor deze app.
- De herkenning gaat via de API van Audd.io. Ik maak zelf een gratis API-sleutel aan en gebruik die pas aan het einde. Tot die tijd werk ik met een stub van Audd.io. De API-sleutel staat in .env en nooit in Git.
- Er is geen beheerderspaneel nodig. Gebruikers moeten zelf een account kunnen aanmaken (afspraak intake).
- Welke statistieken ik maak, mag ik zelf kiezen. Het moeten er minstens twee zijn (afspraak intake).
- Testen is een vast onderdeel van het hele project. Goede tests van de API-koppeling leveren extra punten op (afspraak intake).
- Ik houd elke week een backlog met prioriteiten bij en een takenbord met To do, Doing en Done.
- Vanaf week 2 staat de code in een Git-repository, met een branch per taak.
- Mijn docent gaf aan dat ik de API van Audd.io lokaal kan nabootsen. Dat doe ik met een stub: een vervanger van Audd.io die vaste antwoorden teruggeeft, zodat ik zonder API-sleutel kan controleren of ik het juiste antwoord terugkrijg en of er een foutmelding komt als dat niet zo is.
- Het project duurt 6 weken in plaats van de 8 uit de opdracht. In week 4 ben ik ziek geweest; dat is bekend bij mijn docent. Het werk dat nog moest gebeuren, heb ik verdeeld over week 5 en 6. Daarom vallen de peer review, het testrapport, het verbeterdocument, de eindpresentatie en het reflectieverslag allemaal in week 6. Wat ik daarvoor heb aangepast en wat ik alleen doe als er tijd over is, staat in de herplanning (herplanning.pdf).
## 3. Eisen en wensen

Ik geef elke eis een prioriteit: Moet = verplicht, Zou moeten = belangrijk maar niet verplicht, Kan = alleen als er tijd over is, Niet = hoort niet bij dit project.

### Functionele eisen (wat de app doet)

| Nr | Eis | Prioriteit |
|---|---|---|
| F1 | Gebruikers kunnen een account aanmaken en inloggen. | Moet |
| F2 | Iedere gebruiker ziet alleen zijn eigen platen, luistermomenten en statistieken. | Moet |
| F3 | Platen toevoegen, bekijken, aanpassen en verwijderen, met titel, artiest, releasejaar, genre en conditie. | Moet |
| F4 | Een geluidsfragment uploaden op een apart scherm. | Moet |
| F5 | Het fragment naar Audd.io sturen en de response verwerken. | Moet |
| F6 | De juiste plaat uit de collectie bepalen en automatisch een luistermoment opslaan. | Moet |
| F7 | Duidelijke foutmelding bij geen match, een ongeldig bestand of als Audd.io niet bereikbaar is. | Moet |
| F8 | Minstens twee statistieken tonen (zelf te kiezen, bijvoorbeeld meest gedraaide platen en favoriete artiesten). | Moet |
| F9 | Staat de plaat nog niet in de collectie? Dan aanbieden om hem toe te voegen met de gegevens van Audd.io. Alleen als er tijd over is. (Was Zou moeten; verlaagd bij de herplanning. De melding zelf hoort bij F6 en F7.) | Kan |
| F10 | Een overzicht van de luistergeschiedenis. Alleen als er tijd over is. (Was Zou moeten; verlaagd bij de herplanning.) | Kan |
| F11 | Een derde statistiek, bijvoorbeeld luistergedrag per maand. Alleen als er tijd over is. | Kan |
| F12 | Geluid direct opnemen met de microfoon in de browser. Alleen als er tijd over is. | Kan |
| F13 | Een beheerderspaneel (afgesproken in de intake: niet nodig). | Niet |

### Technische eisen (hoe ik het bouw)

| Nr | Eis | Prioriteit |
|---|---|---|
| T1 | De app is gebouwd in Laravel en volgt de codeconventies van Laravel. | Moet |
| T2 | Alle invoer wordt gevalideerd. | Moet |
| T3 | De API-sleutel staat in .env en dat bestand staat niet in Git. | Moet |
| T4 | Alleen toegestane bestandstypes en een maximale bestandsgrootte voor uploads. | Moet |
| T5 | Geluidsfragmenten worden na de herkenning verwijderd. | Moet |
| T6 | Code staat in Git, met een branch per taak en duidelijke commitberichten. | Moet |
| T7 | Unit tests en feature tests voor de belangrijkste logica; de Audd.io-koppeling wordt getest met een mock, zodat de tests geen echte API-verzoeken doen. | Moet |
| T8 | Uitgebreide tests van de API-koppeling (extra punten volgens de intake). | Zou moeten |
| T9 | Een stub van Audd.io: een lokale vervanger met vaste antwoorden, zodat ik de app zonder API-sleutel kan testen. Aan en uit te zetten in .env. | Zou moeten |

## 4. Taken en urenschatting

Dit zijn alle taken uit de backlog, met de week waarin ik ze doe en een schatting in uren. Dezelfde taken staan op mijn takenbord.

| Taak | Week | Uren |
|---|---|---|
| Intakegesprek voorbereiden, voeren en verslag maken | 1 | 3 |
| Projectplan schrijven | 1 | 6 |
| Takenbord en backlog inrichten | 1 | 1 |
| Overleglog opzetten | 1 | 1 |
| Wireframes van alle schermen | 2 | 4 |
| Use case diagram | 2 | 2 |
| Activiteitendiagram van upload tot luistermoment (ook zonder match) | 2 | 2 |
| ERD en klassendiagram | 2 | 4 |
| Koppeling met Audd.io beschrijven: verzoek, JSON-response, foutafhandeling en stub | 2 | 2 |
| Twee manieren om een nummer aan een plaat te koppelen uitwerken en kiezen | 2 | 3 |
| Hoofdstuk privacy en beveiliging | 2 | 3 |
| Testplan | 2 | 4 |
| Laravel-project opzetten | 2 | 1 |
| Git-repository opzetten op GitHub | 2 | 1 |
| Stub van Audd.io bouwen met vaste antwoorden (herkend, geen match, fout, niet bereikbaar) | 3 | 3 |
| Response van Audd.io verwerken in de code (AuddClient en RecognitionResult) | 3 | 3 |
| Tests met een mock van Audd.io voor alle soorten antwoorden | 3 | 4 |
| Testscript naar Audd.io maken (getest met de stub) | 3 | 2 |
| Feedback docent verwerken: benamingen stub en mock | 3 | 1 |
| Projectdocumenten als PDF op GitHub zetten | 3 | 2 |
| Database: migraties en models | 5 | 2 |
| Registreren en inloggen (Laravel Breeze) | 5 | 2 |
| Zorgen dat gebruikers alleen eigen gegevens zien | 5 | 2 |
| Platen toevoegen, bekijken, aanpassen en verwijderen | 5 | 5 |
| Tests voor accounts en platenbeheer | 5 | 3 |
| Upload-scherm met controle op bestandstype en grootte | 5 | 2 |
| Upload-scherm koppelen aan Audd.io | 5 | 2 |
| Resultaat van de herkenning tonen | 5 | 2 |
| Herkend nummer koppelen aan een plaat uit de collectie | 5 | 4 |
| Luistermoment automatisch opslaan | 5 | 2 |
| Foutmeldingen: geen match, ongeldig bestand, API niet bereikbaar | 5 | 2 |
| Fragment verwijderen na herkenning | 5 | 1 |
| Tests voor upload, koppeling en luistermoment | 5 | 3 |
| Tussentijdse demo geven | 5 | 1 |
| Statistiek 1: meest gedraaide platen | 6 | 2 |
| Statistiek 2: favoriete artiesten | 6 | 2 |
| Peer review geven en ontvangen | 6 | 3 |
| Handmatig testen volgens het testplan | 6 | 3 |
| Testrapport | 6 | 3 |
| Verbeterdocument schrijven en bespreken | 6 | 3 |
| Afgesproken verbeteringen doorvoeren | 6 | 3 |
| Code opschonen | 6 | 2 |
| Gratis API-sleutel aanmaken en de echte Audd.io-koppeling testen | 6 | 1 |
| Eindpresentatie voorbereiden | 6 | 3 |
| Eindpresentatie geven | 6 | 1 |
| Reflectieverslag schrijven | 6 | 4 |
| Voortgangsoverleg, agenda en overleglog (1 uur per week) | Elke week | 5 |
| Totaal |  | 120 |

## 5. Planning per week

Per week staat wat ik doe en wanneer ik op schema lig. In de uren per week zit ook 1 uur voor het overleg en het overleglog.

| Week | Wat ik doe | Klaar als | Uren |
|---|---|---|---|
| 1 | Intake, projectplan, takenbord en overleglog | Het projectplan is akkoord | 12 |
| 2 | Functioneel en technisch ontwerp, testplan, Laravel-project en Git-repository | Ontwerp en testplan zijn akkoord en de repository bevat een werkend leeg project | 27 |
| 3 | Audd.io-koppeling met stub, mock-tests en testscript, feedback verwerken | Ik heb een eerste response van de Audd.io-stub gezien en de tests slagen | 16 |
| 4 | Ziek | – | 0 |
| 5 | Database, accounts, platenbeheer, upload-scherm, koppeling aan plaat, luistermoment, foutafhandeling, tussentijdse demo | Het hele proces werkt van upload tot luistermoment, met tests | 34 |
| 6 | Statistieken, peer review, testen en testrapport, verbeteringen, echte Audd.io, eindpresentatie en reflectieverslag | Twee statistieken werken, de app staat in Git, de presentatie is gegeven en het reflectieverslag is ingeleverd | 31 |
| Totaal |  |  | 120 |

## 6. Risico’s

| Risico | Kans / impact | Wat ik eraan doe |
|---|---|---|
| Een fragment wordt niet herkend (ruis, te kort, onbekende persing). | Groot / middel | Duidelijke melding met een tip, zoals langer of dichter bij de speaker opnemen. De gebruiker kan het opnieuw proberen. |
| Hetzelfde nummer staat op meerdere platen. | Middel / middel | Twee koppelmanieren uitwerken in het technisch ontwerp. Bij twijfel laat de app de gebruiker kiezen. |
| De herkende plaat staat nog niet in de collectie. | Groot / middel | Een duidelijke melding geven. Aanbieden om de plaat toe te voegen met de gegevens van Audd.io bouw ik alleen als er tijd over is (F9, Kan). |
| De gratis verzoeken van de API-sleutel zijn op. | Klein / middel | Ik gebruik de echte API pas aan het einde en test daarvoor met een stub. De stub geeft vaste antwoorden terug, zodat ik de app en de foutmeldingen zonder API-sleutel kan testen. Echte verzoeken gebruik ik zuinig. |
| Audd.io is niet bereikbaar of reageert traag. | Klein / middel | Een time-out instellen en een duidelijke foutmelding tonen. |
| Een gebruiker uploadt een verkeerd of te groot bestand. | Middel / klein | Bestandstype en grootte controleren voordat er iets naar Audd.io gaat. |
| Gebruikers zien gegevens van anderen. | Klein / groot | Toegangsregels (policies) in Laravel, met tests die dit controleren. |
| Privacy en auteursrecht van geluidsfragmenten. | Klein / groot | Fragmenten direct na de herkenning verwijderen en alleen nodige gegevens opslaan. |
| Ik loop achter op de planning, bijvoorbeeld door iets nieuws te moeten leren. | Middel / groot | Eerst de Moet-taken doen, elke week het takenbord bijwerken en achterstand zelf melden in het overleg met een oplossing. Lukt niet alles, dan laat ik eerst de Kan- en Zou moeten-eisen vallen. |

## 7. Werkwijze en overleg

- Elke week heb ik een voortgangsoverleg van 10 tot 15 minuten met mijn docent. Ik stuur vooraf een korte agenda en schrijf de afspraken daarna in mijn overleglog.
- Bij elk overleg laat ik mijn takenbord zien.
- Loop ik achter op de planning, dan meld ik dat zelf in het overleg en stel ik een oplossing voor.
- Problemen tussen de overleggen door meld ik met een bericht aan Glenn.
- In week 6 doe ik een peer review met een medestudent: we bekijken elkaars code en geven schriftelijk feedback.