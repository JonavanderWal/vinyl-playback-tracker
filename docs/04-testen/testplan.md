# Testplan – Vinyl Playback Tracker

Gemaakt door: Jona van der Wal · Docent: Glenn · Versie 2 · Datum: 11 december 2026

## 1. Inleiding

In dit testplan staat hoe ik de Vinyl Playback Tracker test. Voor elke eis uit mijn projectplan staat er minstens één testscenario in, ook voor de foute en uitzonderlijke gevallen. Ik test het hele project door, niet alleen aan het eind: zodra een onderdeel af is, schrijf ik de geautomatiseerde tests en voer ik de handmatige tests uit. De resultaten komen in het testrapport (week 6).

## 2. Soorten tests

| Soort | Wat | Hoe | Wanneer |
|---|---|---|---|
| Unit tests | Losse stukjes logica, zoals het jaar uit een datum halen of titels normaliseren | PHPUnit, map `tests/Unit` | Tijdens het bouwen |
| Feature tests | Hele verzoeken door de app: inloggen, platen beheren, fragment uploaden, toegang tot gegevens | PHPUnit, map `tests/Feature`, met een testdatabase in het geheugen | Tijdens het bouwen, elke keer voor een commit |
| API-tests met stub en mock | De koppeling met Audd.io voor alle soorten antwoorden | `Http::fake()` geeft de vaste antwoorden uit `resources/audd-stub` terug (stub); `Http::assertSent()` controleert het verstuurde verzoek (mock) | Tijdens het bouwen |
| Handmatige tests | De schermen, meldingen en het hele proces zoals een gebruiker het doet | Volgens de scenario's in hoofdstuk 5, in de browser | Week 6, en na elk groot onderdeel |
| Echte API-test | Eén keer de echte koppeling met Audd.io controleren | Testscript `php artisan audd:test` met mijn gratis API-sleutel | Week 6 |

De geautomatiseerde tests doen **nooit** echte verzoeken naar Audd.io. `Http::preventStrayRequests()` laat een test falen als dat toch gebeurt.

## 3. Testomgeving

| Onderdeel | Waarde |
|---|---|
| Computer | Mijn eigen laptop, Windows 11 |
| PHP en Laravel | PHP 8.5 via Laravel Herd, Laravel 13 |
| Database | SQLite; bij geautomatiseerde tests een database in het geheugen (`:memory:`) die per test opnieuw wordt opgebouwd |
| Browser | Microsoft Edge en Google Chrome (laatste versie) |
| Audd.io | Stub (`AUDD_STUB=true`) tijdens het bouwen; de echte API met een gratis sleutel in week 6 |
| Tests draaien | `php artisan test` |

## 4. Testdata

| Testdata | Inhoud |
|---|---|
| Gebruiker A | jona@test.nl / wachtwoord `password`, met 4 platen: Thriller (Michael Jackson), Abbey Road (The Beatles), Rumours (Fleetwood Mac), Kind of Blue (Miles Davis) |
| Gebruiker B | test@test.nl / wachtwoord `password`, met 1 plaat: Thriller (Michael Jackson). Om te controleren dat A en B elkaars gegevens niet zien |
| Dubbele plaat | Bij gebruiker A een tweede plaat van Michael Jackson (Bad), om "meerdere platen passen" te testen |
| Vaste antwoorden voor de stub | `match.json` (Billie Jean – Michael Jackson – Thriller), `no_album.json` (zelfde nummer zonder album, om "meerdere platen passen" te testen), `no_match.json`, `error.json` en het scenario `unavailable` |
| Geluidsbestanden | Een geldig mp3-fragment (± 15 sec), een wav- en een m4a-bestand, een te groot bestand (> 10 MB), een tekstbestand hernoemd naar `.mp3`, en een pdf |
| Luistermomenten | Een seeder met ± 30 luistermomenten verdeeld over de platen van gebruiker A, voor de statistieken |

De testgebruikers en platen maak ik met een **seeder** (`php artisan db:seed`) en in de tests met **factories**.

## 5. Testscenario's per eis

Kolom **Soort**: A = geautomatiseerde test, H = handmatige test.

### F1 – Account aanmaken en inloggen

| Nr | Scenario | Stappen | Verwacht resultaat | Soort |
|---|---|---|---|---|
| T-F1.1 | Account aanmaken | Vul naam, e-mail en twee keer hetzelfde wachtwoord in, klik op Registreren | Account bestaat, gebruiker is ingelogd en ziet Mijn collectie | A ✔ + H ✔ |
| T-F1.2 | E-mail al in gebruik | Registreer met jona@test.nl | Melding "Dit e-mailadres is al in gebruik", geen nieuw account | A ✔ |
| T-F1.3 | Wachtwoorden verschillen | Vul twee verschillende wachtwoorden in | Melding bij het wachtwoordveld, geen account | A ✔ |
| T-F1.4 | Inloggen met juiste gegevens | Log in als gebruiker A | Gebruiker ziet Mijn collectie | A ✔ + H ✔ |
| T-F1.5 | Inloggen met fout wachtwoord | Log in met een fout wachtwoord | Melding "Deze gegevens kloppen niet", niet ingelogd | A ✔ |
| T-F1.6 | Pagina zonder in te loggen | Ga naar /records zonder in te loggen | Doorgestuurd naar het inlogscherm | A ✔ |
| T-F1.7 | Uitloggen | Klik op Uitloggen | Terug naar het inlogscherm, /records niet meer bereikbaar | A ✔ + H ✔ |
| T-F1.8 | Alles in het Nederlands | Open de schermen voor accounts, vul iets verkeerd in en open een pagina die niet bestaat | Alle teksten, meldingen en foutpagina's zijn Nederlands | A ✔ + H ✔ |

### F2 – Alleen eigen gegevens zien

| Nr | Scenario | Stappen | Verwacht resultaat | Soort |
|---|---|---|---|---|
| T-F2.1 | Eigen collectie | Log in als A, open Mijn collectie | Alleen de platen van A, niet die van B | A ✔ |
| T-F2.2 | Plaat van een ander bekijken | Log in als B, open de bewerkpagina van een plaat van A via de URL | Foutpagina 403 | A ✔ |
| T-F2.3 | Plaat van een ander wijzigen | Stuur als B een wijziging voor een plaat van A | 403, plaat is niet veranderd | A ✔ |
| T-F2.4 | Plaat van een ander verwijderen | Stuur als B een verwijderverzoek voor een plaat van A | 403, plaat bestaat nog | A ✔ |
| T-F2.5 | Statistieken alleen eigen | Log in als B | Statistieken tellen alleen de luistermomenten van B | A ✔ |
| T-F2.6 | Koppelen alleen aan eigen plaat | Upload als B een fragment van Thriller | Luistermoment komt bij de Thriller van B, niet bij die van A | A ✔ |

### F3 – Platen beheren

| Nr | Scenario | Stappen | Verwacht resultaat | Soort |
|---|---|---|---|---|
| T-F3.1 | Plaat toevoegen | Vul titel, artiest, jaar, genre en conditie in, klik op Opslaan | Plaat staat in de lijst met alle gegevens | A ✔ + H ✔ |
| T-F3.2 | Alleen verplichte velden | Vul alleen titel en artiest in | Plaat wordt opgeslagen | A ✔ |
| T-F3.3 | Titel leeg | Laat titel leeg | Melding "Titel is verplicht", niets opgeslagen, ingevulde velden blijven staan | A ✔ + H ✔ |
| T-F3.4 | Ongeldig jaar | Vul 1800 of een jaar in de toekomst in | Melding bij het jaar, niets opgeslagen | A ✔ |
| T-F3.5 | Ongeldige conditie | Stuur een conditie die niet in de lijst staat | Melding, niets opgeslagen | A ✔ |
| T-F3.6 | Te lange titel | Vul een titel van 300 tekens in | Melding "maximaal 255 tekens" | A ✔ |
| T-F3.7 | Plaat bewerken | Wijzig het genre van Thriller | Nieuw genre staat in de lijst | A ✔ + H ✔ |
| T-F3.8 | Plaat verwijderen | Verwijder een plaat en bevestig | Plaat is weg, en ook de luistermomenten van die plaat | A ✔ + H ✔ |
| T-F3.9 | Lege collectie | Log in als nieuwe gebruiker | Melding "Je collectie is nog leeg…" | A ✔ + H ✔ |
| T-F3.10 | Zoeken | Zoek op "beatles" | Alleen Abbey Road staat in de lijst | A ✔ + H ✔ |

### F4 – Fragment uploaden

| Nr | Scenario | Stappen | Verwacht resultaat | Soort |
|---|---|---|---|---|
| T-F4.1 | Geldig mp3-fragment | Upload het mp3-fragment | Fragment wordt verstuurd, resultaatmelding verschijnt | A ✔ + H ✔ |
| T-F4.2 | wav en m4a | Upload een wav- en een m4a-bestand | Beide worden geaccepteerd | A ✔ |
| T-F4.3 | Geen bestand gekozen | Klik op Herkennen zonder bestand | Melding "Kies een fragment" | A ✔ |

### F5 – Fragment naar Audd.io sturen en response verwerken

| Nr | Scenario | Stappen | Verwacht resultaat | Soort |
|---|---|---|---|---|
| T-F5.1 | Nummer herkend | Stub-antwoord `match` | Artiest Michael Jackson, titel Billie Jean, album Thriller, jaar 1982 | A ✔ |
| T-F5.2 | Juiste verzoek | Stub-antwoord `match`, bekijk het verstuurde verzoek | POST naar api.audd.io met het bestand en de API-sleutel | A ✔ |
| T-F5.3 | Testscript | `php artisan audd:test fragment.mp3` met elk stub-scenario | Juiste uitvoer per scenario | A ✔ + H ✔ |

### F6 – Juiste plaat bepalen en luistermoment opslaan

| Nr | Scenario | Stappen | Verwacht resultaat | Soort |
|---|---|---|---|---|
| T-F6.1 | Precies één plaat past | Gebruiker B heeft alleen Thriller, stub-antwoord `match` | Luistermoment automatisch opgeslagen bij Thriller, melding "Herkend en opgeslagen" | A ✔ + H ✔ |
| T-F6.2 | Albumnaam wijkt af | Plaat heet "Thriller", Audd.io zegt "Thriller (Remastered)" | Toch gekoppeld aan Thriller | A ✔ |
| T-F6.3 | Artiest met "The" | Plaat van "Beatles", Audd.io zegt "The Beatles" | Toch gekoppeld | A ✔ |
| T-F6.4 | Meerdere platen passen | Audd.io geeft geen album, A heeft Thriller en Bad | Gebruiker krijgt een keuzelijst; na kiezen is het luistermoment opgeslagen | A ✔ + H ✔ |
| T-F6.5 | Gegevens in het luistermoment | Na T-F6.1 | Luistermoment heeft de herkende titel, artiest, album en de tijd | A ✔ |
| T-F6.6 | Normaliseren | Unit test op de RecordMatcher: hoofdletters, haakjes, leestekens, "The " | Juiste schone tekst | A ✔ |
| T-F6.7 | Resultaat verversen of twee keer klikken | Ververs het resultaatscherm en klik nog een keer op opslaan | Er blijft maar één luistermoment | A ✔ |

### F7 – Duidelijke foutmeldingen

| Nr | Scenario | Stappen | Verwacht resultaat | Soort |
|---|---|---|---|---|
| T-F7.1 | Geen match | Stub-antwoord `no_match` | Melding "Geen nummer herkend…", geen luistermoment | A ✔ + H ✔ |
| T-F7.2 | Te groot bestand | Upload een bestand van 12 MB | Melding over maximaal 10 MB, niets naar Audd.io verstuurd | A ✔ + H ✔ |
| T-F7.3 | Verkeerd bestandstype | Upload een pdf | Melding "Kies een mp3, wav of m4a", niets verstuurd | A ✔ + H ✔ |
| T-F7.4 | Nep-mp3 | Upload een tekstbestand hernoemd naar `.mp3` | Geweigerd, want de inhoud is geen audio | A ✔ |
| T-F7.5 | Audd.io niet bereikbaar | Stub-scenario `unavailable` | Melding "De herkenning is nu niet beschikbaar…" | A ✔ + H ✔ |
| T-F7.6 | Foutmelding van Audd.io | Stub-antwoord `error` | Zelfde melding voor de gebruiker, foutcode in het log | A ✔ |
| T-F7.7 | Serverfout of onleesbaar antwoord | HTTP 500 of HTML in plaats van JSON | Melding "niet beschikbaar", app crasht niet | A ✔ |
| T-F7.8 | Antwoord zonder artiest of titel | Stub-antwoord met alleen een album | Afgewezen met een foutmelding | A ✔ |
| T-F7.9 | Plaat niet in de collectie | Stub-antwoord `match`, gebruiker heeft geen Thriller | Melding "Deze plaat staat nog niet in je collectie", geen luistermoment | A ✔ + H ✔ |

### F8 – Statistieken

| Nr | Scenario | Stappen | Verwacht resultaat | Soort |
|---|---|---|---|---|
| T-F8.1 | Meest gedraaide platen | Seeder met luistermomenten | Top 5 in de juiste volgorde met de juiste aantallen | A ✔ + H ✔ |
| T-F8.2 | Favoriete artiesten | Seeder met luistermomenten | Artiesten in de juiste volgorde, aantallen kloppen | A ✔ + H ✔ |
| T-F8.3 | Nog geen luistermomenten | Nieuwe gebruiker | Melding "Nog geen luistermomenten…", geen fout | A ✔ + H ✔ |
| T-F8.4 | Schrijfwijzen van een artiest | Platen van "beatles" en "The Beatles", allebei gedraaid | Eén artiest, met de aantallen samen | A ✔ |
| T-F8.5 | Gelijk aantal | Drie platen die even vaak zijn gedraaid | Ze staan op alfabet, de artiesten ook | A ✔ |

### F9 – Plaat toevoegen als hij nog niet in de collectie staat (Kan: alleen als ik het bouw)

| Nr | Scenario | Stappen | Verwacht resultaat | Soort |
|---|---|---|---|---|
| T-F9.1 | Aanbieden | Stub-antwoord `match`, gebruiker heeft geen Thriller | Melding "staat nog niet in je collectie" met knop Plaat toevoegen | A + H |
| T-F9.2 | Formulier ingevuld | Klik op Plaat toevoegen | Titel Thriller, artiest Michael Jackson en jaar 1982 zijn ingevuld | A + H |
| T-F9.3 | Opslaan koppelt | Sla de plaat op | Plaat staat in de collectie en het luistermoment is gekoppeld | A |
| T-F9.4 | Overslaan | Klik op Overslaan | Geen plaat en geen luistermoment opgeslagen | A |

### F10 – Luistergeschiedenis (Kan: alleen als ik het bouw)

| Nr | Scenario | Stappen | Verwacht resultaat | Soort |
|---|---|---|---|---|
| T-F10.1 | Overzicht | Open de luistergeschiedenis | Luistermomenten van nieuw naar oud, met plaat en tijd | A + H |

### F11 en F12 – Derde statistiek, opnemen met microfoon (Kan: alleen als ik het bouw)

Deze test ik alleen als ik ze bouw. Dan voeg ik hier scenario's toe.

### Technische eisen

| Nr | Eis | Scenario | Verwacht resultaat | Soort |
|---|---|---|---|---|
| T-T1 | Laravel-conventies | `vendor/bin/pint --test` | Geen afwijkingen | A ✔ |
| T-T2 | Alle invoer gevalideerd | Zie T-F1.2–1.3, T-F3.3–3.6, T-F4.3, T-F7.2–7.4 | Ongeldige invoer wordt altijd geweigerd | A ✔ |
| T-T3 | API-sleutel niet in Git | Controleer `git ls-files` en de geschiedenis op `.env` en de sleutel | `.env` en de sleutel staan niet in de repository | H ✔ |
| T-T3b | Geen sleutel ingesteld | Client zonder sleutel en zonder stub-modus | Foutmelding, er wordt niets verstuurd | A ✔ |
| T-T4 | Toegestane bestanden | Zie T-F7.2–7.4 | Alleen mp3, wav, m4a tot 10 MB | A ✔ |
| T-T5 | Fragment wordt verwijderd | Upload een fragment, controleer de opslag | Na het verzoek staat het bestand niet meer op de server, ook niet bij een fout | A ✔ |
| T-T6 | Git-werkwijze | Bekijk de repository | Branch per taak, duidelijke commitberichten | H ✔ |
| T-T7 | Tests zonder echte API | Draai `php artisan test` zonder internet | Alle tests slagen | A |
| T-T8 | Uitgebreide API-tests | Alle scenario's uit F5 en F7 | Elk soort antwoord is getest | A ✔ |
| T-T9 | Stub aan en uit | `AUDD_STUB=true` met elk scenario, daarna `AUDD_STUB=false` met de echte sleutel | Vaste antwoorden van de stub zonder sleutel; met de sleutel het echte antwoord | H (✔ stub) + H (week 6, echt) |

✔ = deze test bestaat al en slaagt (`tests/Feature` en `tests/Unit`). De handmatige tests (H) heb ik uitgevoerd op 15-12-2026. De resultaten staan in `handmatige-tests.md`, de conclusies in het testrapport.

## 6. Hoe ik bevindingen vastleg

- Elke handmatige test krijgt in het testrapport: datum, resultaat (geslaagd of niet geslaagd), wat ik zag en, als het fout ging, een schermafbeelding.
- Gaat een test fout, dan zet ik een taak op het takenbord om het op te lossen en test ik daarna opnieuw.
- Bevindingen die ik niet meer oplos, komen in het verbeterdocument.
- Voor elke commit draai ik `php artisan test`; alleen als alle tests slagen, commit ik.
