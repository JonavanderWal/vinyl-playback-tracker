# AI-logboek – Vinyl Playback Tracker

Gemaakt door: Jona van der Wal · Docent: Glenn

In dit logboek houd ik bij waarvoor ik AI heb gebruikt, wat het opleverde en wat ik zelf heb aangepast, gecontroleerd of besloten. De datums komen uit de Git-geschiedenis. Meer over elke week staat in het projectlogboek (`docs/logs/projectlogboek.md`).

## Afspraken over AI

- In de opdracht staat dat AI mag voor uitleg, foutmeldingen en kleine stukjes code, maar niet voor ontwerpdocumenten, reflectie of complete functies.
- Bij de intake heeft mijn docent gezegd dat ik AI mag gebruiken, zolang ik alles zelf begrijp en kan uitleggen (overleglog, week 1).
- In week 5 hebben we besproken hoe ik AI goed aanstuur. Advies van mijn docent: geef de AI de context van het project in een bestand (`CLAUDE.md`), en laat de AI eerst vragen aan mij stellen, zodat de keuzes van mij blijven (overleglog, week 5).
- Ik heb in dit project veel met AI gewerkt, ook aan code en documenten. Daarom staat hieronder per keer wat ik zelf heb gedaan.

## Logboek

| Datum | Tool | Waarvoor gebruikt | Wat het opleverde | Wat ik heb aangepast of gecontroleerd |
|---|---|---|---|---|
| 25-11-2026 | Claude | Week 1: intake voorbereiden, projectplan, backlog en takenbord | Vragen voor het intakegesprek, opzet van het projectplan met eisen en uren, een script dat de taken op GitHub Projects zet | Het intakegesprek zelf gevoerd. De eisen en prioriteiten gekozen. De planning van 8 naar 6 weken gezet. Na feedback van mijn docent de datum en "Akkoord" uit het projectplan gehaald |
| 25-11-2026 | Claude | Week 1: begrijpen waarom een nummer niet hetzelfde is als een plaat | Uitleg: hetzelfde nummer kan op een album, een single en een verzamelalbum staan | Dit werd de belangrijkste ontwerpkeuze van week 2 |
| 25-11-2026 | Claude | Week 2: functioneel en technisch ontwerp, wireframes, diagrammen en testplan | Wireframes als SVG, diagrammen in Mermaid, drie alternatieven om een nummer aan een plaat te koppelen, een testplan per eis | Gekozen voor alternatief C. De statistieken gekozen (meest gedraaide platen en favoriete artiesten). Gekozen voor SQLite en mp3/wav/m4a tot 10 MB. De ontwerpen laten goedkeuren (te laat, zie overleglog week 6) |
| 25-11-2026 | Claude | Week 2: Laravel-project en repository opzetten | Het Laravel-project, Git met een branch per taak | Gecontroleerd dat `.env` niet in Git staat |
| 26-11-2026 | Claude | Week 3: de koppeling met Audd.io | `AuddClient`, de stub met vaste antwoorden, tests met een mock, het testscript `audd:test` | Mijn docent wees op de juiste termen stub en mock in plaats van "nep-versie". Dat heb ik laten aanpassen in alle documenten en de code |
| 08-12-2026 | Claude | Week 5: herplanning na de ziekteweek | Een nieuwe planning in het projectplan en `herplanning.pdf` | Zelf besloten om F9 en F10 naar Kan te zetten, en dit met mijn docent besproken |
| 09-12-2026 | Claude Code | Week 5: bouwen (accounts, platen, upload) | Code en tests voor taak 21 tot en met 27 | De app in de browser geprobeerd. Daarbij ontdekt dat een echte upload van 3,5 MB mislukte, terwijl de tests slaagden. Dat is daarna opgelost |
| 09-12-2026 | Claude Code | Week 5: foutmelding "Vite manifest not found" | Uitleg: Windows blokkeerde een onderdeel van Vite. Oplossing: Tailwind via een CDN | De oplossing goedgekeurd en vastgelegd in het technisch ontwerp |
| 09-12-2026 | Claude Code | Week 5: `CLAUDE.md` en `AGENTS.md` met de context van mijn project | Een bestand met het doel, de afspraken, de werkwijze en de techniek | Op advies van mijn docent de regel toegevoegd dat de AI eerst vragen aan mij stelt |
| 11-12-2026 | Claude Code | Week 5: koppelen aan een plaat, resultaat, luistermoment, alles in het Nederlands | Code en tests voor taak 28 tot en met 33 | Het hele proces in de browser nagelopen |
| 11-12-2026 | Claude Code | Week 6: statistieken en logo | Statistiekenpagina met 11 tests, een SVG-logo | Zelf gekozen: top 5 voor platen en artiesten, schrijfwijzen van een artiest samen tellen, bij gelijk aantal op alfabet, een blauw label en de naam "Vinyl Playback" |
| 11-12-2026 | Claude Code | Week 6: wireframes vergelijken met de app | Een lijst met de verschillen | Zelf besloten om de wireframes niet aan te passen, maar de verschillen vast te leggen in versie 2 van het functioneel ontwerp |
| 15-12-2026 | Claude Code | Week 6: handmatig testen (38) | Een testlijst per groep en het verslag in `handmatige-tests.md` | 17 tests zelf gedaan in Chrome, met schermafbeeldingen. De 6 tests met de stub-scenario's heeft de AI op mijn verzoek gedaan, omdat het omzetten in `.env` lastig was. Zelf gezien dat het formulier na de herkenning leeg is: dat werd een verbeterpunt |
| 15-12-2026 | Claude Code | Week 6: peer review geven (37) | De code van Arend doorgenomen per checklistpunt, een conceptreview en de PDF | Zijn app zelf geïnstalleerd en uitgeprobeerd, en de review nagelezen voor ik hem stuurde. In de review staat dat de AI heeft meegeholpen |
| 15-12-2026 | Claude Code | Week 6: peer review ontvangen verwerken | `peer-review-ontvangen.md` en installatiestappen in de README | Zelf mijn reactie gegeven: ik ben het eens met de feedback, en het sleepvak is een goede toevoeging. Met Arend besproken op 15 december |
| 16-12-2026 | Claude Code | Week 6: huisstijl | Een kleurenpalet in het blauw van mijn logo, nieuwe knoppen en menu | Zelf gekozen wat ik wilde aanpassen (de algemene uitstraling). Gecontroleerd dat alle 119 tests nog slagen |
| 16-12-2026 | Claude Code | Week 6: testrapport (39) en verbeterdocument (40) | Beide documenten, met de resultaten uit het testplan en de verbeterpunten | Het verbeterdocument bespreek ik nog met mijn docent |
| 16-12-2026 | Claude Code | Week 6: eindpresentatie (44) | Dia's en sprekersnotities | Na mijn gesprek met de docent de presentatie laten ombouwen naar het verloop van het proces. Besloten om de echte Audd.io-sleutel niet meer voor de presentatie te gebruiken |
| 16-12-2026 | Claude Code | Week 6: dit AI-logboek | Een eerste versie op basis van mijn projectlogboek en de Git-geschiedenis | Zelf nagelopen en aangevuld, vooral week 1 tot en met 3 |

## Wat ik ervan geleerd heb

- **Context helpt.** Sinds `CLAUDE.md` er is, weet de AI in een nieuwe chat meteen waar het project over gaat. Daarvoor moest ik veel opnieuw uitleggen.
- **De AI eerst vragen laten stellen** zorgt dat de keuzes van mij blijven: de statistieken, het logo, de wireframes en het verbeterpunt.
- **Zelf testen blijft nodig.** De tests van de AI slaagden, maar de echte upload van 3,5 MB mislukte toch. Dat zag ik pas in de browser.
- **Ik moet alles kunnen uitleggen.** Daarom staat in het projectlogboek een tabel "Keuzes die ik moet kunnen uitleggen".
- **Wat ik de volgende keer anders doe:** het AI-logboek vanaf week 1 elke week bijhouden, in plaats van achteraf.
