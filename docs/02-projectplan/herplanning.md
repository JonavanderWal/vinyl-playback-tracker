# Herplanning – Vinyl Playback Tracker

Gemaakt door: Jona van der Wal · Docent: Glenn · Hoort bij: projectplan versie 2

## 1. Waarom een herplanning

In week 4 ben ik ziek geweest. Ik heb die week niet aan het project gewerkt en er was geen voortgangsoverleg. Mijn docent weet hiervan. Het project moet aan het einde van **week 6** af zijn, dus het werk dat nog moest gebeuren, past niet meer in de oude planning van 7 weken.

In deze herplanning staat wat ik heb aangepast:

- welke taken ik heb verschoven naar een andere week;
- welke taken minder uren krijgen;
- wat ik heb geschrapt;
- welke eisen een lagere prioriteit krijgen en ik alleen doe **als er tijd over is**.

Het projectplan zelf is bijgewerkt naar de nieuwe planning.

## 2. Oude en nieuwe planning

| Week | Oude planning (7 weken) | Nieuwe planning (6 weken) |
|---|---|---|
| 1 | Intake, projectplan, takenbord, Laravel-project, stub van Audd.io en testscript (18 uur) | Intake, projectplan, takenbord en overleglog (12 uur) ✔ |
| 2 | Functioneel en technisch ontwerp, testplan en Git-repository (26 uur) | Functioneel en technisch ontwerp, testplan, Laravel-project en Git-repository (27 uur) ✔ |
| 3 | Database, accounts en platenbeheer, met tests (18 uur) | Audd.io-koppeling met stub, mock-tests en testscript, feedback verwerken (16 uur) ✔ |
| 4 | Upload-scherm, koppeling met Audd.io, tests met mock, tussentijdse demo (15 uur) | **Ziek** (0 uur) |
| 5 | Koppeling aan plaat, luistermoment, foutafhandeling, peer review (18 uur) | Database, accounts, platenbeheer, upload-scherm, koppeling aan plaat, luistermoment, foutafhandeling, tussentijdse demo (34 uur) |
| 6 | Statistieken, handmatig testen, testrapport, verbeterdocument (18 uur) | Statistieken, peer review, testen en testrapport, verbeteringen, echte Audd.io, eindpresentatie en reflectieverslag (31 uur) |
| 7 | Verbeteringen, echte Audd.io, code opschonen, eindpresentatie en reflectieverslag (22 uur) | – (vervallen) |
| **Totaal** | **135 uur** | **120 uur** |

✔ = af.

Week 1 tot en met 3 heb ik opnieuw ingedeeld naar wat ik echt in die weken heb gedaan. Het werk aan de Audd.io-koppeling (stub, mock-tests en testscript) heb ik in week 3 gedaan, in plaats van in week 1 en 4.

## 3. Wat ik heb geschrapt

| Wat | Was | Waarom |
|---|---|---|
| Week 7 | 22 uur | Het project eindigt in week 6. Het werk uit week 7 staat nu in week 6. |
| Buffer voor uitloop | 2 uur | Er is geen ruimte meer voor een buffer. In plaats daarvan schuif ik Kan-eisen door (zie hoofdstuk 4). |
| Voorbereiden van de tussentijdse demo | 1 uur | De demo is nu een korte demonstratie tijdens het voortgangsoverleg van week 5 (1 uur in plaats van 2). |

## 4. Eisen die ik alleen doe als er tijd over is

Deze eisen blijven in het projectplan staan, maar krijgen prioriteit **Kan**. Ik doe ze alleen als alle Moet-eisen af zijn en er nog tijd over is.

| Eis | Wat | Oude prioriteit | Nieuwe prioriteit | Wat er gebeurt als ik het niet bouw |
|---|---|---|---|---|
| F9 | Plaat toevoegen vanuit het resultaatscherm, met titel en artiest al ingevuld | Zou moeten | Kan | De gebruiker krijgt de melding "Deze plaat staat nog niet in je collectie" en voegt de plaat zelf toe via Mijn collectie. Die melding hoort bij F6 en F7 en blijft Moet. |
| F10 | Overzicht van de luistergeschiedenis | Zou moeten | Kan | De luistermomenten worden wel opgeslagen en gebruikt voor de statistieken, maar er is geen apart overzicht. |
| F11 | Derde statistiek (luistergedrag per maand) | Kan | Kan | Geen verandering: er zijn al twee statistieken (Moet). |
| F12 | Geluid opnemen met de microfoon | Kan | Kan | Geen verandering: de gebruiker uploadt een bestand. |

Alle **Moet-eisen** (F1 tot en met F8 en T1 tot en met T7) blijven Moet. Die horen bij de opdracht en worden altijd gebouwd.

## 5. Taken met minder uren

Bij een paar taken heb ik de schatting verlaagd, omdat ik de opzet al heb (bijvoorbeeld de koppeling met Audd.io en de tests) of omdat ik de taak kleiner maak.

| Taak | Oud | Nieuw |
|---|---|---|
| Database: migraties en models | 3 | 2 |
| Platen toevoegen, bekijken, aanpassen en verwijderen | 6 | 5 |
| Tests voor accounts en platenbeheer | 4 | 3 |
| Upload-scherm met controle op bestandstype en grootte | 3 | 2 |
| Resultaat van de herkenning tonen | 3 | 2 |
| Herkend nummer koppelen aan een plaat uit de collectie | 5 | 4 |
| Foutmeldingen: geen match, ongeldig bestand, API niet bereikbaar | 3 | 2 |
| Statistiek 1 en 2 | 3 + 3 | 2 + 2 |
| Handmatig testen volgens het testplan | 4 | 3 |
| Verbeterdocument schrijven en bespreken | 4 | 3 |
| Afgesproken verbeteringen doorvoeren | 6 | 3 |
| Code opschonen | 3 | 2 |
| Reflectieverslag schrijven | 5 | 4 |
| Tussentijdse demo | 2 | 1 |

## 6. Gevolgen voor de opleverdata

Door de ziekteweek schuiven een paar opleverdata op ten opzichte van de opdracht:

| Product | Volgens de opdracht | Nieuw |
|---|---|---|
| Tussentijdse demo | Week 4 | Week 5 |
| Peer review | Einde week 5 | Week 6 |
| Geautomatiseerde tests en testrapport | Einde week 6 | Week 6 (tests al vanaf week 3) |
| Verbeterdocument | Einde week 6 | Week 6 |
| Verbeteringen doorvoeren | Week 7 | Week 6 |
| Eindpresentatie en reflectieverslag | Week 8 | Week 6 |

## 7. Als het nog steeds niet lukt

Week 5 (34 uur) en week 6 (31 uur) zijn zwaar. Elke week kijk ik op het takenbord of ik op schema lig. Lukt het niet, dan:

1. laat ik eerst de Kan-eisen vallen (F9 tot en met F12);
2. daarna verklein ik de verbeteringen in week 6 tot de belangrijkste punten uit het verbeterdocument;
3. meld ik het zelf in het voortgangsoverleg, met een voorstel wat ik dan wel oplever.
