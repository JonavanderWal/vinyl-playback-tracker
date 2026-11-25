# Projectplan Vinyl Playback Tracker

Gemaakt door: Jona van der Wal · Docent: Glenn · Versie 1 · Datum: 25 november 2026

## 1. Over de app

Vinyl Playback Tracker is een webapp voor muziekliefhebbers en is gericht op mensen die vinylplaten verzamelen en ook echt draaien. Met de app houd je bij welke platen je draait. Je uploadt een kort geluidsfragment van de plaat die op dat moment speelt. De app herkent het nummer via Audd.io, zoekt de juiste plaat in je eigen collectie en slaat een luistermoment op. Zo zie je welke platen je het vaakst draait en hoe je luistert.

Ik bouw deze app alleen, in 7 weken, als proefexamen. Daarna lever ik hem op aan mijn docent. In dit projectplan beschrijf ik wat de app moet kunnen, welke taken ik daarvoor doe, hoeveel tijd ik daarvoor nodig heb en welke risico’s ik zie.

## 2. Uitgangspunten

- Ik bouw de app in Laravel (PHP), met Blade en Tailwind voor de schermen.
- Database: SQLite. Dat is eenvoudig op te zetten en genoeg voor deze app.
- De herkenning gaat via de API van Audd.io. Ik maak zelf een gratis API-sleutel aan en gebruik die pas aan het einde. Tot die tijd werk ik met de nep-versie. De API-sleutel staat in .env en nooit in Git.
- Er is geen beheerderspaneel nodig. Gebruikers moeten zelf een account kunnen aanmaken (afspraak intake).
- Welke statistieken ik maak, mag ik zelf kiezen. Het moeten er minstens twee zijn (afspraak intake).
- Testen is een vast onderdeel van het hele project. Goede tests van de API-koppeling leveren extra punten op (afspraak intake).
- Ik houd elke week een backlog met prioriteiten bij en een takenbord met To do, Doing en Done.
- Vanaf week 2 staat de code in een Git-repository, met een branch per taak.
- Mijn docent gaf aan dat ik de API van Audd.io lokaal kan nabootsen met placeholders. Dat doe ik met een nep-versie, zodat ik zonder API-sleutel kan controleren of ik het juiste antwoord terugkrijg en of er een foutmelding komt als dat niet zo is.
- Het project duurt 7 weken in plaats van de 8 uit de opdracht. De eindpresentatie en het reflectieverslag vallen daarom in week 7, samen met de verbeteringen.
## 3. Eisen en wensen

Ik geef elke eis een prioriteit: Moet = verplicht, Zou moeten = belangrijk maar niet verplicht, Kan = als er tijd over is, Niet = hoort niet bij dit project.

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
| F9 | Staat de plaat nog niet in de collectie? Dan aanbieden om hem toe te voegen met de gegevens van Audd.io. | Zou moeten |
| F10 | Een overzicht van de luistergeschiedenis. | Zou moeten |
| F11 | Een derde statistiek, bijvoorbeeld luistergedrag per maand. | Kan |
| F12 | Geluid direct opnemen met de microfoon in de browser. | Kan |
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
| T7 | Unit tests en feature tests voor de belangrijkste logica; de Audd.io-koppeling wordt getest met een nagebootste response. | Moet |
| T8 | Uitgebreide tests van de API-koppeling (extra punten volgens de intake). | Zou moeten |
| T9 | Een lokale nep-versie van Audd.io (fake) met placeholder-antwoorden, zodat ik de app zonder API-sleutel kan testen. Aan en uit te zetten in .env. | Zou moeten |

## 4. Taken en urenschatting

Dit zijn alle taken uit de backlog, met de week waarin ik ze doe en een schatting in uren. Dezelfde taken staan op mijn takenbord.

| Taak | Week | Uren |
|---|---|---|
| Intakegesprek voorbereiden, voeren en verslag maken | 1 | 3 |
| Projectplan schrijven | 1 | 6 |
| Takenbord en backlog inrichten | 1 | 1 |
| Overleglog opzetten | 1 | 1 |
| Laravel-project opzetten | 1 | 1 |
| Nep-versie van Audd.io bouwen met placeholder-antwoorden (herkend, geen match, fout, niet bereikbaar) | 1 | 3 |
| Testscript naar Audd.io maken (getest met de nep-versie) | 1 | 2 |
| Wireframes van alle schermen | 2 | 4 |
| Use case diagram | 2 | 2 |
| Activiteitendiagram van upload tot luistermoment (ook zonder match) | 2 | 2 |
| ERD en klassendiagram | 2 | 4 |
| Koppeling met Audd.io beschrijven: verzoek, JSON-response, foutafhandeling en nep-versie | 2 | 2 |
| Twee manieren om een nummer aan een plaat te koppelen uitwerken en kiezen | 2 | 3 |
| Hoofdstuk privacy en beveiliging | 2 | 3 |
| Testplan | 2 | 4 |
| Git-repository opzetten op GitHub | 2 | 1 |
| Database: migraties en models | 3 | 3 |
| Registreren en inloggen (Laravel Breeze) | 3 | 2 |
| Zorgen dat gebruikers alleen eigen gegevens zien | 3 | 2 |
| Platen toevoegen, bekijken, aanpassen en verwijderen | 3 | 6 |
| Tests voor accounts en platenbeheer | 3 | 4 |
| Upload-scherm met controle op bestandstype en grootte | 4 | 3 |
| Upload-scherm koppelen aan Audd.io | 4 | 2 |
| Response van Audd.io verwerken en tonen | 4 | 3 |
| Tests met een nagebootste Audd.io-response | 4 | 4 |
| Tussentijdse demo voorbereiden en geven | 4 | 2 |
| Herkend nummer koppelen aan een plaat uit de collectie | 5 | 5 |
| Luistermoment automatisch opslaan | 5 | 2 |
| Foutmeldingen: geen match, ongeldig bestand, API niet bereikbaar | 5 | 3 |
| Fragment verwijderen na herkenning | 5 | 1 |
| Tests voor koppeling en luistermoment | 5 | 3 |
| Peer review geven en ontvangen | 5 | 3 |
| Statistiek 1 | 6 | 3 |
| Statistiek 2 | 6 | 3 |
| Handmatig testen volgens het testplan | 6 | 4 |
| Testrapport | 6 | 3 |
| Verbeterdocument schrijven en bespreken | 6 | 4 |
| Afgesproken verbeteringen doorvoeren | 7 | 6 |
| Code opschonen | 7 | 3 |
| Eindpresentatie voorbereiden | 7 | 3 |
| Eindpresentatie geven | 7 | 1 |
| Reflectieverslag schrijven | 7 | 5 |
| Buffer voor uitloop | 7 | 2 |
| Gratis API-sleutel aanmaken en de echte Audd.io-koppeling testen | 7 | 1 |
| Voortgangsoverleg, agenda en overleglog (1 uur per week) | Elke week | 7 |
| Totaal |  | 135 |

## 5. Planning per week

Per week staat wat ik doe en wanneer ik op schema lig. In de uren per week zit ook 1 uur voor het overleg en het overleglog.

| Week | Wat ik doe | Klaar als | Uren |
|---|---|---|---|
| 1 | Intake, projectplan, takenbord, Laravel-project, nep-versie van Audd.io en testscript | Projectplan is akkoord en ik heb een eerste (nep-)response van Audd.io gezien | 18 |
| 2 | Functioneel en technisch ontwerp, testplan en Git-repository | Ontwerp is akkoord en de repository bevat een werkend leeg project | 26 |
| 3 | Database, accounts en platenbeheer, met validatie en tests | Een gebruiker kan inloggen en eigen platen beheren, en er zijn tests | 18 |
| 4 | Upload-scherm, koppeling met Audd.io, tests met mock, tussentijdse demo | Een fragment wordt herkend en de response is zichtbaar verwerkt | 15 |
| 5 | Koppeling aan plaat, luistermoment, foutafhandeling, peer review | Het hele proces werkt en de peer review is gedaan | 18 |
| 6 | Statistieken, handmatig testen, testrapport, verbeterdocument | Twee statistieken werken en de verbeteringen zijn afgesproken | 18 |
| 7 | Verbeteringen doorvoeren, echte Audd.io testen, code opschonen, eindpresentatie en reflectieverslag | De app is af en staat in Git, de presentatie is gegeven en het reflectieverslag is ingeleverd | 22 |
| Totaal |  |  | 135 |

## 6. Risico’s

| Risico | Kans / impact | Wat ik eraan doe |
|---|---|---|
| Een fragment wordt niet herkend (ruis, te kort, onbekende persing). | Groot / middel | Duidelijke melding met een tip, zoals langer of dichter bij de speaker opnemen. De gebruiker kan het opnieuw proberen. |
| Hetzelfde nummer staat op meerdere platen. | Middel / middel | Twee koppelmanieren uitwerken in het technisch ontwerp. Bij twijfel laat de app de gebruiker kiezen. |
| De herkende plaat staat nog niet in de collectie. | Groot / middel | Melding geven en aanbieden om de plaat toe te voegen met de gegevens van Audd.io. |
| De gratis verzoeken van de API-sleutel zijn op. | Klein / middel | Ik gebruik de echte API pas aan het einde en test daarvoor met de nep-versie. Ik bouw een lokale nep-versie van Audd.io met placeholder-antwoorden, zodat ik de app en de foutmeldingen zonder API-sleutel kan testen. Echte verzoeken gebruik ik zuinig. |
| Audd.io is niet bereikbaar of reageert traag. | Klein / middel | Een time-out instellen en een duidelijke foutmelding tonen. |
| Een gebruiker uploadt een verkeerd of te groot bestand. | Middel / klein | Bestandstype en grootte controleren voordat er iets naar Audd.io gaat. |
| Gebruikers zien gegevens van anderen. | Klein / groot | Toegangsregels (policies) in Laravel, met tests die dit controleren. |
| Privacy en auteursrecht van geluidsfragmenten. | Klein / groot | Fragmenten direct na de herkenning verwijderen en alleen nodige gegevens opslaan. |
| Ik loop achter op de planning, bijvoorbeeld door iets nieuws te moeten leren. | Middel / groot | Eerst de Moet-taken doen, elke week het takenbord bijwerken en achterstand zelf melden in het overleg met een oplossing. In week 7 zit buffer. |

## 7. Werkwijze en overleg

- Elke week heb ik een voortgangsoverleg van 10 tot 15 minuten met mijn docent. Ik stuur vooraf een korte agenda en schrijf de afspraken daarna in mijn overleglog.
- Bij elk overleg laat ik mijn takenbord zien.
- Loop ik achter op de planning, dan meld ik dat zelf in het overleg en stel ik een oplossing voor.
- Problemen tussen de overleggen door meld ik met een bericht aan Glenn.
- In week 5 doe ik een peer review met een medestudent: we bekijken elkaars code en geven schriftelijk feedback.
## 8. Akkoord

Akkoord docent: ja / nee

Datum: ________

Opmerkingen: ________
