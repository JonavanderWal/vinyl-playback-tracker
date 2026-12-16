# Verbeterdocument – Vinyl Playback Tracker

Taak 40 · Gemaakt door: Jona van der Wal · Datum: 16 december 2026

## 1. Waar de verbeterpunten vandaan komen

Ik heb alle bronnen nagelopen:

| Bron | Document | Wat eruit kwam |
|---|---|---|
| Testrapport en handmatige tests | `docs/04-testen/testrapport.md`, `handmatige-tests.md` | Geen fouten. Wel bevindingen B1 tot en met B7 |
| Peer review van Arend Zaag | `docs/07-reflectie/peer-review-ontvangen.md` | Leeg formulier na de herkenning, geen sleepvak, geen installatiestappen in de README |
| Overleg met de docent | `docs/logs/overleglog.md` | De prioriteiten van F9 en F10 (Kan) en de afspraak over de echte API-sleutel aan het einde |
| Eigen bevindingen tijdens het bouwen | `docs/logs/projectlogboek.md` | Het probleem met verzamelalbums |

Bevindingen die al zijn opgelost, staan niet in de tabel: de installatiestappen in de README (B4) en het menu op een smal scherm (B6). De echte Audd.io-test (B7) is al een geplande taak (43).

## 2. Verbeterpunten

| Nr | Probleem | Bron | Oorzaak | Voorstel | Prioriteit | Tijd (uur) | Afspraak docent |
|---|---|---|---|---|---|---|---|
| V1 | Na de herkenning opent Plaat toevoegen een leeg formulier. De gebruiker moet titel, artiest en jaar opnieuw intypen, terwijl de app ze al weet | Testrapport B1 (handmatige test), peer review Arend | F9 (plaat toevoegen vanuit het resultaat) heeft na de herplanning prioriteit Kan en is niet gebouwd | De link naar Plaat toevoegen geeft de herkende titel, artiest en het jaar mee. Het formulier is dan al ingevuld en de gebruiker kan nog iets aanpassen voor hij op Opslaan klikt. Met tests T-F9.1 en T-F9.2 | Hoog | 2 | Nog bespreken |
| V2 | Bij Fragment uploaden is er geen sleepvak, zoals in de wireframe. Er is alleen een gewoon bestandsveld | Testrapport B2, peer review Arend, functioneel ontwerp hoofdstuk 8 | Bewust eenvoudig gehouden, zonder extra JavaScript, om tijd te besparen | Een groot vak waar je een bestand in kunt slepen, gemaakt met Alpine.js. Het gewone bestandsveld blijft eronder werken, ook zonder JavaScript | Midden | 1,5 | Nog bespreken |
| V3 | Noemt Audd.io een ander album (bijvoorbeeld een verzamelalbum), dan zegt de app dat de plaat niet in de collectie staat, ook als de gebruiker platen van die artiest heeft | Testrapport B3, eigen bevinding | Het koppelen (alternatief C) vergelijkt artiest én album. Een verzamelalbum heeft een andere naam dan de plaat | Geen plaat met dat album, wel platen van die artiest? Dan laat de app die platen zien en kiest de gebruiker zelf, net als bij meerdere passende platen | Laag | 3 | Nog bespreken |
| V4 | Het voorbeeldtestbestand van Laravel (`tests/Unit/ExampleTest.php`) staat er nog. Het test niets van mijn app | Testrapport B5, eigen controle | Hoort bij de installatie van Laravel en is blijven staan | Verwijderen, als onderdeel van code opschonen (taak 42) | Laag | 0,5 | Nog bespreken |

**Prioriteit:** Hoog = merkt de gebruiker elke keer, en is door twee bronnen genoemd. Midden = staat in het goedgekeurde ontwerp. Laag = komt weinig voor of merkt de gebruiker niet.

## 3. Planning

Ik bespreek dit document met mijn docent. De punten die we afspreken, voer ik uit als taak 41. De kolom "Afspraak docent" vul ik daarna in.

| Volgorde | Wat | Tijd (uur) | Wanneer |
|---|---|---|---|
| 1 | V1 – Formulier invullen na de herkenning | 2 | Na het overleg, als eerste: dit merkt de gebruiker het meest |
| 2 | V4 – Voorbeeldtest weghalen (samen met code opschonen, taak 42) | 0,5 | Direct daarna |
| 3 | V2 – Sleepvak bij uploaden | 1,5 | Als er tijd over is |
| 4 | V3 – Kiezen uit platen van dezelfde artiest | 3 | Als er tijd over is, anders na het proefexamen |
| | **Totaal** | **7** | |

Na elk punt draai ik alle tests, voeg ik nieuwe tests toe aan het testplan en werk ik het functioneel ontwerp bij.
