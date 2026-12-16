# Testrapport – Vinyl Playback Tracker

Taak 39 · Gemaakt door: Jona van der Wal · Datum: 16 december 2026

## 1. Samenvatting

Ik heb de app getest volgens mijn testplan (`docs/04-testen/testplan.md`), met geautomatiseerde tests (A) en handmatige tests in de browser (H).

| | Aantal |
|---|---|
| Scenario's in het testplan | 66 |
| Geslaagd | 60 |
| Deels geslaagd | 1 (T-T9: de stub werkt, de echte sleutel moet nog) |
| Niet getest | 5 (F9 en F10, niet gebouwd) |
| Mislukt | 0 |
| Geautomatiseerde tests (`php artisan test`) | 119 geslaagd, 0 mislukt |
| Handmatige tests | 23 geslaagd, 0 mislukt |

**Conclusie:** alle eisen met prioriteit Moet (F1 tot en met F8) werken en zijn getest. Er zijn geen fouten gevonden. Wel zijn er drie verbeterpunten, die naar het verbeterdocument gaan.

## 2. Hoe ik heb getest

- **Geautomatiseerd:** 119 tests met PHPUnit, op 16-12-2026 voor het laatst gedraaid. Ze gebruiken een database in het geheugen en doen nooit een echt verzoek naar Audd.io. In plaats daarvan gebruik ik een **stub** (vaste antwoorden uit `resources/audd-stub`) en een **mock** (controleert of het verzoek naar Audd.io klopt).
- **Handmatig:** 23 scenario's in Google Chrome op 15-12-2026. De uitgebreide resultaten, met wat ik zag en schermafbeeldingen, staan in `docs/04-testen/handmatige-tests.md`. Zeventien tests deed ik zelf. De zes tests met de stub-scenario's heeft de AI-assistent op mijn verzoek gedaan.
- **Peer review:** Arend Zaag heeft mijn app op 15-12-2026 ook uitgeprobeerd (`docs/07-reflectie/peer-review-ontvangen.md`).

## 3. Resultaten per functionaliteit

A = geautomatiseerde test, H = handmatige test.

### F1 – Account en inloggen

Prioriteit: Moet

| Nr | Scenario | Testvorm | Datum | Werkelijk resultaat | Geslaagd? | Conclusie of actie |
|---|---|---|---|---|---|---|
| T-F1.1 | Account aanmaken | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F1.2 | E-mail al in gebruik | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F1.3 | Wachtwoorden verschillen | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F1.4 | Inloggen met juiste gegevens | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F1.5 | Inloggen met fout wachtwoord | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F1.6 | Pagina zonder in te loggen | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F1.7 | Uitloggen | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F1.8 | Alles in het Nederlands | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |

**Conclusie:** Registreren, inloggen, uitloggen en de toegang zonder inloggen werken. Alle teksten zijn Nederlands. **F1 voldoet.**

### F2 – Alleen eigen gegevens

Prioriteit: Moet

| Nr | Scenario | Testvorm | Datum | Werkelijk resultaat | Geslaagd? | Conclusie of actie |
|---|---|---|---|---|---|---|
| T-F2.1 | Eigen collectie | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F2.2 | Plaat van een ander bekijken | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F2.3 | Plaat van een ander wijzigen | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F2.4 | Plaat van een ander verwijderen | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F2.5 | Statistieken alleen eigen | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F2.6 | Koppelen alleen aan eigen plaat | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |

**Conclusie:** Een gebruiker kan de platen, luistermomenten en statistieken van een ander niet zien of wijzigen (403). **F2 voldoet.**

### F3 – Platen beheren

Prioriteit: Moet

| Nr | Scenario | Testvorm | Datum | Werkelijk resultaat | Geslaagd? | Conclusie of actie |
|---|---|---|---|---|---|---|
| T-F3.1 | Plaat toevoegen | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F3.2 | Alleen verplichte velden | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F3.3 | Titel leeg | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F3.4 | Ongeldig jaar | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F3.5 | Ongeldige conditie | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F3.6 | Te lange titel | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F3.7 | Plaat bewerken | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F3.8 | Plaat verwijderen | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F3.9 | Lege collectie | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F3.10 | Zoeken | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |

**Conclusie:** Toevoegen, bewerken, verwijderen en zoeken werken, en foute invoer wordt geweigerd met een duidelijke melding. **F3 voldoet.**

### F4 – Fragment uploaden

Prioriteit: Moet

| Nr | Scenario | Testvorm | Datum | Werkelijk resultaat | Geslaagd? | Conclusie of actie |
|---|---|---|---|---|---|---|
| T-F4.1 | Geldig mp3-fragment | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F4.2 | wav en m4a | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F4.3 | Geen bestand gekozen | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |

**Conclusie:** mp3, wav en m4a worden geaccepteerd. **F4 voldoet.**

### F5 – Koppeling met Audd.io

Prioriteit: Moet

| Nr | Scenario | Testvorm | Datum | Werkelijk resultaat | Geslaagd? | Conclusie of actie |
|---|---|---|---|---|---|---|
| T-F5.1 | Nummer herkend | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F5.2 | Juiste verzoek | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F5.3 | Testscript | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |

**Conclusie:** Het verzoek naar Audd.io klopt en het antwoord wordt goed verwerkt. Getest met de stub en een mock. **F5 voldoet**, maar de test met de echte sleutel moet nog (taak 43).

### F6 – Plaat bepalen en luistermoment opslaan

Prioriteit: Moet

| Nr | Scenario | Testvorm | Datum | Werkelijk resultaat | Geslaagd? | Conclusie of actie |
|---|---|---|---|---|---|---|
| T-F6.1 | Precies één plaat past | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F6.2 | Albumnaam wijkt af | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F6.3 | Artiest met "The" | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F6.4 | Meerdere platen passen | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F6.5 | Gegevens in het luistermoment | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F6.6 | Normaliseren | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F6.7 | Resultaat verversen of twee keer klikken | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |

**Conclusie:** Het koppelen werkt, ook als het album of de artiest net anders geschreven is. Bij meerdere platen kiest de gebruiker. Dubbel klikken geeft geen dubbel luistermoment. **F6 voldoet.**

### F7 – Foutmeldingen

Prioriteit: Moet

| Nr | Scenario | Testvorm | Datum | Werkelijk resultaat | Geslaagd? | Conclusie of actie |
|---|---|---|---|---|---|---|
| T-F7.1 | Geen match | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F7.2 | Te groot bestand | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F7.3 | Verkeerd bestandstype | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F7.4 | Nep-mp3 | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F7.5 | Audd.io niet bereikbaar | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F7.6 | Foutmelding van Audd.io | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F7.7 | Serverfout of onleesbaar antwoord | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F7.8 | Antwoord zonder artiest of titel | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F7.9 | Plaat niet in de collectie | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |

**Conclusie:** Elke fout geeft een duidelijke Nederlandse melding en de app crasht niet. Er wordt geen luistermoment opgeslagen. **F7 voldoet.**

### F8 – Statistieken

Prioriteit: Moet

| Nr | Scenario | Testvorm | Datum | Werkelijk resultaat | Geslaagd? | Conclusie of actie |
|---|---|---|---|---|---|---|
| T-F8.1 | Meest gedraaide platen | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F8.2 | Favoriete artiesten | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F8.3 | Nog geen luistermomenten | A + H | 15-12-2026 en 16-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-F8.4 | Schrijfwijzen van een artiest | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-F8.5 | Gelijk aantal | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |

**Conclusie:** Beide statistieken tonen de juiste volgorde en aantallen. **F8 voldoet.**

### F9 en F10 – Niet gebouwd (Kan)

Prioriteit: Kan

| Nr | Scenario | Testvorm | Datum | Werkelijk resultaat | Geslaagd? | Conclusie of actie |
|---|---|---|---|---|---|---|
| T-F9.1 | Aanbieden | A + H | – | Niet gebouwd | Niet getest | F9 heeft prioriteit Kan. Wel als verbeterpunt V1. |
| T-F9.2 | Formulier ingevuld | A + H | – | Niet gebouwd | Niet getest | Het formulier is leeg. Verbeterpunt V1. |
| T-F9.3 | Opslaan koppelt | A | – | Niet gebouwd | Niet getest | Hoort bij F9 (Kan). |
| T-F9.4 | Overslaan | A | – | Niet gebouwd | Niet getest | Hoort bij F9 (Kan). |
| T-F10.1 | Overzicht | A + H | – | Niet gebouwd | Niet getest | F10 heeft prioriteit Kan. |

**Conclusie:** Deze eisen hebben na de herplanning prioriteit Kan en zijn niet gebouwd. Daarom zijn ze niet getest.

### Technische eisen

Prioriteit: –

| Nr | Scenario | Testvorm | Datum | Werkelijk resultaat | Geslaagd? | Conclusie of actie |
|---|---|---|---|---|---|---|
| T-T1 | Laravel-conventies: `vendor/bin/pint --test` | A | 16-12-2026 | `vendor/bin/pint --test`: geen afwijkingen | Ja | Voldoet. |
| T-T2 | Alle invoer gevalideerd: Zie T-F1.2–1.3, T-F3.3–3.6, T-F4.3, T-F7.2–7.4 | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-T3 | API-sleutel niet in Git: Controleer `git ls-files` en de geschiedenis op `.env` en de sleutel | H | 15-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-T3b | Geen sleutel ingesteld: Client zonder sleutel en zonder stub-modus | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-T4 | Toegestane bestanden: Zie T-F7.2–7.4 | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-T5 | Fragment wordt verwijderd: Upload een fragment, controleer de opslag | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-T6 | Git-werkwijze: Bekijk de repository | H | 15-12-2026 | Zoals verwacht (zie handmatige tests) | Ja | Voldoet. |
| T-T7 | Tests zonder echte API: Draai `php artisan test` zonder internet | A | 16-12-2026 | Niet zonder internet gedraaid. Wel zorgt `Http::preventStrayRequests()` dat elke test faalt die een echt verzoek probeert | Ja (indirect) | Geen actie: dit bewijst hetzelfde. |
| T-T8 | Uitgebreide API-tests: Alle scenario's uit F5 en F7 | A | 16-12-2026 | Zoals verwacht | Ja | Voldoet. |
| T-T9 | Stub aan en uit: `AUDD_STUB=true` met elk scenario, daarna `AUDD_STUB=false` met de echte sleutel | H | 15-12-2026 | Stub: elk scenario geeft het vaste antwoord. Echte sleutel: nog niet | Deels | De echte test hoort bij taak 43. |

**Conclusie:** Code volgens de Laravel-conventies, alle invoer gevalideerd, geen sleutel in Git en fragmenten worden nooit bewaard. **De technische eisen voldoen**, behalve de test met de echte Audd.io-sleutel (taak 43).

## 4. Uitkomst van de geautomatiseerde tests

Uitvoer van `php artisan test` op 16-12-2026:

```
Tests:    119 passed (390 assertions)
Duration: ± 5 s
```

| Testbestand | Wat het test | Tests |
|---|---|---|
| `Feature/Records/RecordManagementTest` | Platen toevoegen, bewerken, verwijderen, zoeken en validatie (F3) | 17 |
| `Feature/Records/RecordPolicyTest` | Alleen je eigen platen (F2) | 2 |
| `Feature/Recognition/UploadFragmentTest` | Uploaden, bestandstypes, grootte, foutmeldingen, fragment wordt verwijderd (F4, F7, T-T5) | 14 |
| `Feature/Recognition/RegisterListenTest` | Luistermoment opslaan, kiezen uit meerdere platen, niet dubbel (F6) | 9 |
| `Feature/Recognition/RecordMatcherTest` | Het juiste album en de juiste artiest vinden (F6) | 7 |
| `Feature/Audd/AuddClientTest` | Het verzoek naar Audd.io en elk soort antwoord, met stub en mock (F5, F7) | 9 |
| `Feature/Audd/AuddTestCommandTest` | Het testscript `audd:test` (T-F5.3) | 5 |
| `Feature/Statistics/StatisticsTest` | Top 5 platen en artiesten (F8, T-F2.5) | 11 |
| `Feature/DutchLanguageTest` | Alles in het Nederlands (T-F1.8) | 5 |
| `Feature/Auth/*`, `Feature/ProfileTest` | Registreren, inloggen, wachtwoord en profiel (F1, uit Breeze) | 23 |
| `Unit/*` | Normaliseren van titels en het omzetten van het antwoord van Audd.io | 7 |

Sommige tests draaien met meerdere sets testdata, daarom is het totaal 119. De code-opmaak is gecontroleerd met `vendor/bin/pint --test`: geen afwijkingen.

## 5. Bevindingen

| Nr | Bevinding | Bron | Wat er is gedaan of nog moet gebeuren |
|---|---|---|---|
| B1 | Na de herkenning opent Plaat toevoegen een leeg formulier. Titel, artiest en jaar zijn al bekend, maar moeten opnieuw worden ingetypt | Handmatige test (na T-F7.9) en peer review | Naar het verbeterdocument (V1) |
| B2 | Bij Fragment uploaden is er geen sleepvak, zoals in de wireframe | Functioneel ontwerp en peer review | Naar het verbeterdocument (V2) |
| B3 | Als Audd.io een ander album noemt (bijvoorbeeld een verzamelalbum), zegt de app dat de plaat niet in de collectie staat, ook als je platen van die artiest hebt | Eigen bevinding tijdens het bouwen | Naar het verbeterdocument (V3) |
| B4 | In de README stonden geen installatiestappen, daardoor moest Arend zelf een `.env` maken | Peer review | Opgelost op 15-12-2026 |
| B5 | Het voorbeeldtestbestand van Laravel (`tests/Unit/ExampleTest.php`) staat er nog | Eigen controle | Naar het verbeterdocument (V4), hoort bij code opschonen (taak 42) |
| B6 | Het menu brak af over twee regels op een scherm van ± 650 pixels breed | Eigen controle in de browser | Opgelost in week 6 |
| B7 | De echte koppeling met Audd.io is nog niet getest | Testplan T-T9 | Taak 43, met een gratis API-sleutel |

## 6. Conclusie

**Voldoet de software aan de eisen?** Ja. Alle eisen met prioriteit Moet (F1 tot en met F8) zijn gebouwd, getest en geslaagd. Ook de technische eisen voldoen: de code volgt de Laravel-conventies, alle invoer wordt gevalideerd, de API-sleutel staat niet in Git en fragmenten worden nooit bewaard. Tijdens het testen is geen enkele fout gevonden.

**Wat is niet getest, en waarom niet?**
- **F9 en F10:** die hebben na de herplanning prioriteit Kan en zijn niet gebouwd.
- **De echte Audd.io-API:** alles is getest met de stub. Het verzoek dat de app verstuurt, is wel met een mock gecontroleerd. De test met de echte sleutel doe ik in taak 43.
- **Tests zonder internet (T-T7)** heb ik niet apart gedaan. Dat is niet nodig: elke test die een echt verzoek probeert, faalt vanzelf.
