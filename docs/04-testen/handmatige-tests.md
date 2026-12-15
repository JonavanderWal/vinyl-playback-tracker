# Handmatige tests – Vinyl Playback Tracker

Gemaakt door: Jona van der Wal · Docent: Glenn · Hoort bij: testplan versie 2

Dit zijn alle scenario's met een **H** uit het testplan. Ik voer ze zelf uit in de browser, in deze volgorde. Zo kloppen de aantallen en hoef ik de testdata tussendoor niet opnieuw te vullen. De conclusies komen in het testrapport.

**Uitkomst:** alle 23 tests zijn geslaagd. Ik heb er 17 zelf uitgevoerd; de 6 tests van groep 3 heeft de AI-assistent op mijn verzoek uitgevoerd (zie groep 3). Er zijn geen fouten gevonden. Wel is er één bevinding buiten de scenario's, met een verbeterpunt (zie onderaan).

- **Resultaat:** geslaagd of niet geslaagd.
- **Wat ik zag:** kort, in mijn eigen woorden. Gaat er iets fout, dan maak ik een schermafbeelding.

## Voorbereiding

| Onderdeel | Waarde |
|---|---|
| App starten | `php artisan serve`, daarna http://127.0.0.1:8000 |
| Browser | Google Chrome |
| Testgebruikers | `jona@test.nl` en `test@test.nl`, wachtwoord `password` |
| Audd.io | De stub (`AUDD_STUB=true`). Die geeft vaste antwoorden, dus het maakt niet uit welk nummer er in het fragment zit |
| Testbestanden | Map `testbestanden` (staat niet in Git): een eigen mp3-fragment, `te-groot.wav` en `geen-audio.pdf` |

## Groep 1 – Inloggen en statistieken (jona@test.nl)

| Nr | Wat ik doe | Wat er moet gebeuren | Datum | Resultaat | Wat ik zag |
|---|---|---|---|---|---|
| T-F1.4 | Inloggen met `jona@test.nl` en `password` | Ik zie Mijn collectie met 5 platen | 15-12-2026 | Geslaagd | Inloggen lukte. Ik zag Mijn collectie met de 5 platen van jona@test.nl. |
| T-F8.1 | Op Statistieken klikken en naar de platen kijken | Thriller 12×, Abbey Road 7×, Rumours 6×, Bad 3×, Kind of Blue 2×. De staafjes passen bij de aantallen | 15-12-2026 | Geslaagd | De platen en de aantallen klopten, en de staafjes pasten bij de aantallen. |
| T-F8.2 | Naar de favoriete artiesten kijken | Michael Jackson 15, The Beatles 7, Fleetwood Mac 6, Miles Davis 2 | 15-12-2026 | Geslaagd | De favoriete artiesten stonden erbij en de aantallen klopten. |
| T-F3.10 | Bij Mijn collectie zoeken op `beatles` | Alleen Abbey Road staat in de lijst | 15-12-2026 | Geslaagd | Zoeken op "beatles" werkte: alleen Abbey Road stond in de lijst. |
| T-F1.7 | Uitloggen via het menu onder mijn naam, daarna zelf naar `/records` gaan | Ik kom op het inlogscherm, ook bij `/records` | 15-12-2026 | Geslaagd | Na het uitloggen ging ik zelf naar /records. Ik kwam op de inlogpagina terecht, niet op een andere pagina. |

**Conclusie groep 1:** alle 5 tests geslaagd. Er zijn geen fouten gevonden.

## Groep 2 – Nieuw account en platen beheren

| Nr | Wat ik doe | Wat er moet gebeuren | Datum | Resultaat | Wat ik zag |
|---|---|---|---|---|---|
| T-F1.1 | Een account aanmaken met `handtest@test.nl` en een zelfbedacht testwachtwoord | Ik ben ingelogd en zie Mijn collectie | 15-12-2026 | Geslaagd | Account aanmaken lukte. Daarna zag ik Mijn collectie en kon ik platen toevoegen. |
| T-F3.9 | Naar Mijn collectie kijken | "Je collectie is nog leeg. Voeg je eerste plaat toe." | 15-12-2026 | Geslaagd | Ik zag de melding "Je collectie is nog leeg. Voeg je eerste plaat toe." |
| T-F8.3 | Op Statistieken klikken | "Nog geen luistermomenten. Upload een fragment om te beginnen." | 15-12-2026 | Geslaagd | Ik zag de melding "Nog geen luistermomenten. Upload een fragment om te beginnen." |
| T-F7.9 | Mijn fragment uploaden, terwijl ik nog geen platen heb | "Deze plaat staat nog niet in je collectie". Bij Statistieken staat nog niets | 15-12-2026 | Geslaagd | Ik uploadde een eigen mp3. Herkend: Billie Jean – Michael Jackson (album Thriller, 1982). Melding: "Deze plaat staat nog niet in je collectie", met een link Plaat toevoegen. Er is geen luistermoment opgeslagen. Zie `schermafbeeldingen/T-F7.9-niet-in-collectie.png`. |
| T-F3.1 | Een plaat toevoegen: Thriller, Michael Jackson, 1982, Pop, Goed | De plaat staat in de lijst met alle gegevens | 15-12-2026 | Geslaagd | De plaat toevoegen lukte en de plaat stond in de lijst. |
| T-F3.3 | Nog een plaat toevoegen, met artiest Queen: (a) titel leeg laten, (b) alleen een spatie als titel | (a) De browser vraagt om het veld in te vullen. (b) De app meldt "Titel is verplicht" en Queen blijft staan. Er komt geen plaat bij | 15-12-2026 | Geslaagd | (a) Zonder titel kon ik de plaat niet opslaan. (b) Met alleen een spatie als titel kreeg ik "Titel is verplicht". |
| T-F3.7 | Thriller bewerken: genre veranderen in Disco | In de lijst staat Disco | 15-12-2026 | Geslaagd | Het genre veranderen lukte en het nieuwe genre stond goed in de lijst. |
| T-F4.1 | Mijn mp3-fragment uploaden | Het resultaat verschijnt: Billie Jean van Michael Jackson, herkend en opgeslagen | 15-12-2026 | Geslaagd | Eerst Thriller van Michael Jackson toegevoegd. Daarna mijn eigen mp3 geüpload: het nummer werd herkend en het luistermoment werd opgeslagen bij Thriller. |
| T-F3.8 | Bij Statistieken kijken (Thriller 1×). Daarna Thriller verwijderen en bevestigen, en opnieuw bij Statistieken kijken | De plaat is weg en het luistermoment ook | 15-12-2026 | Geslaagd | Bij Statistieken ging Thriller omhoog naar 1×. Na het verwijderen van Thriller waren de plaat en het luistermoment weg. |
| T-F1.8 | Uitloggen, inloggen met een fout wachtwoord, en naar `/bestaat-niet` gaan. Ook Profiel en de andere schermen bekijken | Alle teksten, meldingen en foutpagina's zijn Nederlands | 15-12-2026 | Geslaagd | Bij een fout wachtwoord kreeg ik de melding "Deze gegevens kloppen niet." Alle teksten waren Nederlands. De pagina `/bestaat-niet` gaf "404 – Pagina niet gevonden". Zie `schermafbeeldingen/T-F1.8-fout-wachtwoord.png` en `schermafbeeldingen/T-F1.8-pagina-niet-gevonden.png`. |

Het uploaden (T-F7.9, T-F4.1 en T-F3.8) heb ik later gedaan, omdat ik op school eerst geen fragment had.

**Conclusie groep 2:** alle 10 tests geslaagd. Er zijn geen fouten gevonden.

## Groep 3 – Herkennen en foutmeldingen

Voor sommige tests verander ik in `.env` de regel `AUDD_STUB_SCENARIO`. Na het opslaan herstart `php artisan serve` vanzelf.

**Let op:** deze zes tests heeft de AI-assistent (Claude) op mijn verzoek uitgevoerd, in de browser die in de Claude-app zit. Ik vond het lastig om zelf steeds het scenario in `.env` om te zetten. De AI zette het scenario om, uploadde `reserve-fragment.wav`, `te-groot.wav` en `geen-audio.pdf` via het formulier en maakte bij elke test een schermafbeelding. De bestanden zijn met een script in het bestandsveld gezet, dus niet via het venster van Windows.

| Nr | Wat ik doe | Wat er moet gebeuren | Datum | Resultaat | Wat ik zag |
|---|---|---|---|---|---|
| T-F6.1 | Scenario `match`. Inloggen met `test@test.nl` en een fragment uploaden | "Herkend en opgeslagen" bij Thriller, met de juiste datum en tijd | 15-12-2026 | Geslaagd | Ingelogd als test@test.nl, scenario `match`. Melding "Herkend en opgeslagen": het luistermoment is opgeslagen bij Thriller op 15-12-2026 om 12:50, de juiste datum en tijd. Zie `schermafbeeldingen/T-F6.1-herkend-en-opgeslagen.jpg`. |
| T-F7.2 | `te-groot.wav` uploaden | "Het bestand is te groot. Het mag maximaal 10 MB zijn." | 15-12-2026 | Geslaagd | `te-groot.wav` (11,4 MB) gaf de melding "Het bestand is te groot. Het mag maximaal 10 MB zijn." Zie `schermafbeeldingen/T-F7.2-te-groot.jpg`. |
| T-F7.3 | `geen-audio.pdf` uploaden (kies in het venster eerst "Alle bestanden") | "Dit bestand kan niet worden gebruikt. Kies een mp3, wav of m4a van maximaal 10 MB." | 15-12-2026 | Geslaagd | `geen-audio.pdf` gaf de melding "Dit bestand kan niet worden gebruikt. Kies een mp3, wav of m4a van maximaal 10 MB." Zie `schermafbeeldingen/T-F7.3-geen-audio.jpg`. |
| T-F7.1 | Scenario `no_match`, een fragment uploaden | "Geen nummer herkend…". Bij Statistieken komt er niets bij | 15-12-2026 | Geslaagd | Scenario `no_match`. Melding "Geen nummer herkend. Probeer een langer fragment of neem dichter bij de speaker op." Bij Statistieken bleef Thriller op 1×. Zie `schermafbeeldingen/T-F7.1-geen-nummer-herkend.jpg`. |
| T-F7.5 | Scenario `unavailable`, een fragment uploaden | "De herkenning is nu niet beschikbaar. Probeer het later opnieuw." | 15-12-2026 | Geslaagd | Scenario `unavailable`. Melding "De herkenning is nu niet beschikbaar. Probeer het later opnieuw." Zie `schermafbeeldingen/T-F7.5-niet-beschikbaar.jpg`. |
| T-F6.4 | Scenario `no_album`. Inloggen met `jona@test.nl`, een fragment uploaden en Bad kiezen | Ik kan kiezen uit Bad en Thriller. Daarna staat Bad bij Statistieken op 4× | 15-12-2026 | Geslaagd | Ingelogd als jona@test.nl, scenario `no_album`. De vraag "Bij welke plaat hoort dit nummer?" met de keuze uit Bad en Thriller. Na het kiezen van Bad: "Herkend en opgeslagen" bij Bad. Bij Statistieken stond Bad op 4× en Michael Jackson op 16. Zie `schermafbeeldingen/T-F6.4-plaat-kiezen.jpg` en `T-F6.4-opgeslagen-bij-bad.jpg`. |

Na deze groep is het scenario teruggezet op `match`.

**Conclusie groep 3:** alle 6 tests geslaagd. Er zijn geen fouten gevonden.

## Groep 4 – Controles van de repository

| Nr | Wat ik doe | Wat er moet gebeuren | Datum | Resultaat | Wat ik zag |
|---|---|---|---|---|---|
| T-T3 | `git ls-files .env` en `git log --all --oneline -- .env` uitvoeren, en op GitHub in `.env.example` kijken | Beide opdrachten geven niets terug. In `.env.example` is de sleutel leeg | 15-12-2026 | Geslaagd | `git ls-files .env` en `git log --all --oneline -- .env` gaven allebei niets terug, dus `.env` staat niet in Git en heeft er nooit in gestaan. Zie `schermafbeeldingen/T-T3-env-niet-in-git.png`. In `.env.example` op GitHub staat achter `AUDD_API_TOKEN=` niets. |
| T-T6 | Op GitHub de branches en de commits bekijken | Een branch per taak en duidelijke commitberichten | 15-12-2026 | Geslaagd | Er is een branch per taak en alle namen zijn duidelijk. De commitberichten zijn allemaal duidelijk en in het Nederlands. Zie `schermafbeeldingen/T-T6-github-repository.png`. |

**Conclusie groep 4:** beide tests geslaagd.

## Wat ik nu niet test

| Nr | Waarom niet |
|---|---|
| T-F5.3 | Het testscript is al getest met elk stub-scenario |
| T-F9.1, T-F9.2 en T-F10.1 | F9 en F10 hebben prioriteit Kan en zijn niet gebouwd |

## Bevindingen buiten de testscenario's

| Datum | Wat ik zag | Verwacht? |
|---|---|---|
| 15-12-2026 | Na T-F7.9 klikte ik op Plaat toevoegen. Het formulier was leeg: titel en artiest van het herkende nummer stonden er niet in. Zie `schermafbeeldingen/F9-plaat-toevoegen-leeg-formulier.png`. | Ja. Een ingevuld formulier hoort bij F9, en dat is niet gebouwd (functioneel ontwerp, hoofdstuk 8). Verbeterpunt: titel, artiest en jaar van het herkende nummer alvast invullen. Dan kan ik meteen op Opslaan klikken, en toch nog iets aanpassen als ik wil. |
| T-T9 (echte Audd.io) | Hoort bij taak 43, met de echte API-sleutel |
