# Vinyl Playback Tracker – projectinformatie voor AI-assistenten (AGENTS.md)

Dit bestand geeft een AI-assistent (Claude, of een andere via `AGENTS.md`) de context van dit project, zodat een nieuwe chat meteen weet waar het over gaat. `CLAUDE.md` en `AGENTS.md` hebben dezelfde inhoud: pas ze allebei aan.

## Over het project

- **Proefexamen** van Jona van der Wal (GitHub: JonavanderWal). Docent: Glenn. De app wordt alleen opgeleverd aan de docent en daarna niet echt gebruikt.
- **De app:** muziekliefhebbers uploaden een kort geluidsfragment van de vinylplaat die ze draaien. De app herkent het nummer via de API van Audd.io, koppelt het aan de juiste plaat uit hun collectie en slaat een luistermoment op. Daarnaast: platen beheren en statistieken.
- **De opdracht** staat niet in de repository. De belangrijkste eisen staan hieronder (laatste producten), in `docs/02-projectplan/projectplan.md` (hoofdstuk 3) en in de ontwerpen.
- **Repository:** https://github.com/JonavanderWal/vinyl-playback-tracker (public).
- **Takenbord:** GitHub Project 1, https://github.com/users/JonavanderWal/projects/1 (public). Kolommen To do / Doing / Done, velden Week en Uren.

## Stand van zaken en planning

- Het project duurt **6 weken**. Week 1–3 af, **week 4 ziek**, week 5 en 6 voor de rest (zie `docs/02-projectplan/herplanning.pdf`).
- Week 5: de bouwtaken (21–33) zijn af. Het hele proces werkt: inloggen, platen beheren, fragment uploaden, herkennen, koppelen aan een plaat en het luistermoment opslaan.
- Week 6: de statistieken (35, 36), het eigen logo en versie 2 van het functioneel ontwerp (afwijkingen van de wireframes) zijn af.
- **Handmatig testen (38) is af** (15-12-2026): alle 23 scenario's geslaagd, zie `docs/04-testen/handmatige-tests.md` met schermafbeeldingen in `docs/04-testen/schermafbeeldingen`. Jona deed er 17 zelf in Google Chrome; de 6 tests van groep 3 (stub-scenario's) deed de AI op zijn verzoek. Testbestanden staan in de map `testbestanden` (niet in Git).
- **Peer review (37) is af** (15-12-2026) met Arend Zaag (SportConnect): `docs/07-reflectie/peer-review-gegeven.md` en `peer-review-ontvangen.md`. De AI schreef de gegeven review met Jona; Jona probeerde de app zelf uit. Arend gaf 8× Goed en 1× Kan beter (leeg formulier na de herkenning).
- **16-12-2026:** huisstijl in het blauw van het logo (palet `brand` in `layouts/assets.blade.php`, FO hoofdstuk 8). Testrapport (39, `docs/04-testen/testrapport.md`), verbeterdocument (40, `docs/05-verbetervoorstellen/verbeterdocument.md`, V1–V4, nog te bespreken met de docent) en de presentatie (44, `docs/06-presentatie`: dia's als HTML → PDF via `tools/edge_pdf.py`, plus sprekersnotities). Jona geeft de presentatie op 16-12-2026 (45). Afspraak met de docent: de presentatie gaat vooral over het verloop van het proces per week en de keuzes; de dia's zijn daarom een tijdlijn. Feedback van de docent: projectplan op tijd goedgekeurd, FO, TO en wireframes te laat (ook voor het reflectieverslag).
- **Nog te doen, in deze volgorde:**
  1. Verbeterdocument bespreken met de docent (40); de afgesproken punten zijn taak 41.
  2. Echte Audd.io testen (43): Jona maakt de gratis sleutel aan. Dit kan los van de rest.
  3. Code opschonen (42), met V4.
  4. Het reflectieverslag (46): vraag Jona naar zijn eigen ervaring.
- De actuele status per taak staat in `docs/02-projectplan/backlog.csv` en op het takenbord. Wat er per week gebeurde, staat in `docs/logs/projectlogboek.md`.

## Wat de opdracht vraagt voor de laatste producten (week 6)

Samenvatting in eigen woorden. De volledige opdracht is een Word-bestand van Jona (`Proefexamen – Vinyl Playback Tracker.docx`, in de map Downloads); vraag erom als iets onduidelijk is. Let op: de opdracht gaat uit van 8 weken en "VinylVault", maar wij werken met 6 weken en zonder bedachte opdrachtgever.

- **Peer review (37):** Jona en een medestudent bekijken elkaars code en geven elkaar schriftelijk feedback. Gegeven én ontvangen feedback bewaren in `docs/07-reflectie`. Af.
- **Handmatig testen (38):** alle scenario's met een H in het testplan, met datum, resultaat, bevinding en een schermafbeelding als iets fout gaat.
- **Testrapport (39):** de resultaten van alle functionaliteiten (automatisch en handmatig) met per resultaat een conclusie. In `docs/04-testen`.
- **Verbeterdocument (40):** feedback uit het testrapport, de peer review en het overleg. Per verbeterpunt: probleem, bron, oorzaak, oplossing, prioriteit en geschatte tijd, plus een haalbare planning. In `docs/05-verbetervoorstellen`. Jona bespreekt met de docent welke punten worden uitgevoerd; die zijn taak 41.
- **Eindpresentatie (44, 45):** ongeveer 15 minuten plus vragen. Een demo van het hele proces, het ontwerp en de technische keuzes met onderbouwing, hoe er getest is en de uitkomsten, en problemen met oplossingen. Afgestemd op het publiek: wat heeft de gebruiker eraan, en hoe werkt het voor een ontwikkelaar. In `docs/06-presentatie`. Gebruik de tabel "Keuzes die ik moet kunnen uitleggen" uit het projectlogboek.
- **Reflectieverslag (46):** met concrete voorbeelden over de eigen prestaties, de samenwerking (docent en peer review), gekregen en gegeven feedback, het werken met een externe API en het koppelen van een analoog aan een digitaal proces, het gebruik van AI, en wat Jona de volgende keer anders doet. In `docs/07-reflectie`. Het gaat over Jona's eigen ervaring: vraag ernaar en verzin niets. Het projectlogboek geeft de voorbeelden.

## Openstaande punten

Haal een punt hier weg zodra het klaar is.

- **Idee voor het verbeterdocument:** noemt Audd.io een ander album dan de plaat van de gebruiker (bijvoorbeeld een verzamelalbum), dan zegt de app dat de plaat niet in de collectie staat, ook als de gebruiker wel platen van die artiest heeft. Dat volgt het ontwerp. Mogelijke verbetering: de gebruiker dan laten kiezen uit zijn platen van die artiest.
- **Verbeterpunt voor het verbeterdocument:** een sleepvak bij Fragment uploaden, zoals in de wireframe. Nu is het een gewoon bestandsveld. Ook genoemd door Arend in de peer review; Jona vindt het een goede toevoeging.
- **Verbeterpunt van Jona (uit het handmatig testen, 15-12-2026):** na de herkenning opent Plaat toevoegen een leeg formulier. Jona wil dat titel, artiest en jaar van het herkende nummer al zijn ingevuld, zodat je meteen op Opslaan kunt klikken en toch nog iets kunt aanpassen. Dit is een deel van F9 (Kan). Komt in het verbeterdocument (40). Ook genoteerd als bevinding in `handmatige-tests.md`, en genoemd door Arend in de peer review (bron: handmatig testen én peer review).
- **Door Jona zelf:** de tussentijdse demo geven (34); de docent vertellen dat er een versie 2 is van het functioneel ontwerp, het technisch ontwerp en het testplan; de datums invullen in de overleglog en het intakeverslag.

## Afspraken met de docent

- AI mag gebruikt worden, zolang Jona alles zelf begrijpt en kan uitleggen. Laat de AI vooral vragen aan Jona stellen over het project (zie Werkwijze). Leg code en keuzes dus uit in eenvoudige woorden.
- Gebruik de juiste termen: **stub** (vervanger met vaste antwoorden) en **mock** (vervanger die ook controleert hoe hij is aangeroepen). Nooit "nep-versie" of "placeholder".
- Statistieken mogen vrij gekozen worden (minstens twee): meest gedraaide platen en favoriete artiesten.
- Geen beheerderspaneel. Testen is belangrijk; goede API-tests leveren extra punten op.
- De echte Audd.io-API-sleutel (gratis) wordt pas aan het einde gebruikt (taak 43). Tot die tijd werkt alles met de stub.
- F9 (plaat toevoegen vanuit het resultaat) en F10 (luistergeschiedenis) hebben prioriteit **Kan**: alleen als er tijd over is.

## Werkwijze (belangrijk)

- **Stel eerst vragen aan Jona** (advies van de docent, week 5). Begin je aan een nieuwe taak of een nieuw document, stel dan eerst een paar gerichte vragen over wat Jona wil, en wacht op het antwoord. Zo blijven de keuzes van Jona.
  - Kijk eerst zelf in de documenten en de code: vraag niet naar iets wat daar al staat.
  - Stel maximaal drie of vier korte vragen per keer, met een voorstel of opties erbij.
  - Bij kleine dingen (een typefout, een duidelijke opdracht) hoeft dit niet.
  - Vraag bij documenten over Jona's eigen ervaring altijd door, en verzin niets.
- **Taal:** Nederlands, in eenvoudige woorden en korte zinnen. Documenten in de **ik-vorm** (Jona schrijft). Geen bedachte opdrachtgever: de app is "een webapp voor muziekliefhebbers".
- **Git:**
  - Per taak een branch (`feature/...` of `docs/...`), daarna `git merge --no-ff` in `main` en pushen (`main` + de branch).
  - **Nooit "Claude", "Anthropic" of een `Co-Authored-By`-regel in commits of pull requests.** Auteur is alleen JonavanderWal.
  - Commitberichten in het Nederlands: een korte titel en een paar regels uitleg.
  - Op deze computer werkt pushen via **PowerShell-git** (`C:\Program Files\Git\cmd\git.exe`); Git Bash mist libcurl.
  - `.env` en API-sleutels komen nooit in Git.
- **Na elke afgeronde taak:**
  1. In `docs/02-projectplan/backlog.csv` de status op `Done` zetten.
  2. `python tools/projectplan.py --board` draaien: zet het takenbord gelijk.
  3. `docs/logs/projectlogboek.md` aanvullen: wat er gedaan is, waar we tegenaan liepen en de oplossing, met taaknummers.
- **Keuzes en uitleg altijd vastleggen, zonder dat Jona erom hoeft te vragen:**
  - Een technische keuze of een afwijking van het ontwerp: in hoofdstuk 8 van `docs/03-ontwerp/technisch-ontwerp.md`, met de reden. Werk ook de tabellen en diagrammen erboven bij.
  - Vraagt Jona waarom iets zo werkt: zet een kort antwoord in de tabel "Keuzes die ik moet kunnen uitleggen" onderaan het projectlogboek.
  - Een afwijking van een wireframe: in hoofdstuk 8 van `docs/03-ontwerp/functioneel-ontwerp.md`, met de reden. De wireframes zelf blijven zoals ze zijn goedgekeurd.
  - Een nieuwe test: het scenario en de ✔ in `docs/04-testen/testplan.md`.
  - Maak daarna de PDF van het gewijzigde document opnieuw.
- **Na een gesprek met de docent:** de afspraken in `docs/logs/overleglog.md` en in het projectlogboek zetten. Datums vult Jona zelf in.
- **Planning aanpassen:** de taken en weken staan in de tabellen van hoofdstuk 4 en 5 van `docs/02-projectplan/projectplan.md`. Daarna `python tools/projectplan.py --pdf --board`.
- **Documenten naar PDF:** `python tools/md2pdf.py docs/03-ontwerp/technisch-ontwerp.md` (ook voor het functioneel ontwerp, het testplan en de herplanning). Gebruikt Microsoft Edge en een CDN voor Mermaid.

## Techniek

- **Laravel 13**, PHP 8.5 via **Laravel Herd** (Windows), database **SQLite**.
- **Laravel Breeze (Blade)** voor registreren, inloggen en profiel.
- **Tailwind CSS en Alpine.js via een CDN** (`resources/views/layouts/assets.blade.php`). Er is **geen npm/Vite-build nodig**. Reden: Windows (Slim app-beheer) blokkeerde een native onderdeel van Vite. Niet terugzetten naar `@vite` zonder overleg.
- **De app is volledig Nederlands** (`APP_LOCALE=nl`). Teksten van Breeze, meldingen, foutpagina's en e-mails staan in `lang/nl.json` en `lang/nl/*.php`. Nieuwe teksten schrijf je direct in het Nederlands in de view.
- Tests draaien met `withoutVite()` (in `tests/TestCase.php`) en `Http::preventStrayRequests()`: er gaan nooit echte verzoeken naar Audd.io.
- Code in de Laravel-conventies; controleer de opmaak met `vendor/bin/pint`.

## Audd.io-koppeling

- `app/Services/Audd/AuddClient.php`: stuurt een fragment (POST, multipart, `file` + `api_token`) en zet de JSON om in een `RecognitionResult`. Geeft een `AuddException` bij een fout van Audd.io, en een `AuddUnavailableException` bij geen verbinding, een time-out of een 5xx.
- `app/Services/Audd/AuddStub.php`: de stub. Die vangt verzoeken af met `Http::fake()` en geeft vaste antwoorden uit `resources/audd-stub/` (`match.json`, `no_album.json`, `no_match.json`, `error.json`, en het scenario `unavailable`).
- `.env`: `AUDD_STUB=true` en `AUDD_STUB_SCENARIO=match|no_album|no_match|error|unavailable`. Met `AUDD_STUB=false` en `AUDD_API_TOKEN` wordt het echte Audd.io gebruikt.
- Testscript: `php artisan audd:test pad/naar/fragment.mp3`.

## Belangrijke bestanden

| Pad | Wat |
|---|---|
| `app/Models/Record.php`, `Listen.php`, `User.php` | Platen, luistermomenten en de relaties |
| `app/Policies/RecordPolicy.php` | Gebruikers zien en wijzigen alleen hun eigen platen (anders 403) |
| `app/Http/Controllers/RecordController.php` | Mijn collectie: zoeken, toevoegen, bewerken, verwijderen |
| `app/Http/Controllers/RecognitionController.php` | Fragment uploaden (`/upload`), resultaat tonen of plaat kiezen (`/upload/resultaat`) en het luistermoment opslaan |
| `app/Http/Controllers/StatisticsController.php` | Statistieken (`/statistieken`): top 5 platen en top 5 artiesten, zie technisch ontwerp 8.2 |
| `app/Services/RecordMatcher.php` | Zoekt de passende platen bij een herkend nummer (alternatief C) |
| `php/uploads.ini` + `AppServiceProvider` | Zorgt dat `php artisan serve` uploads tot 10 MB aankan en de tijdelijke map van Windows kent |
| `app/Http/Requests/*` | Validatie met Nederlandse foutmeldingen. Upload: mp3/wav/m4a, max. 10 MB |
| `resources/views/records/*`, `recognitions/*`, `statistics/*` | De schermen |
| `database/seeders/DatabaseSeeder.php` | Testdata uit het testplan |
| `tests/Feature/{Records,Recognition,Audd,Statistics}` | Tests per testscenario uit het testplan (T-F1 t/m T-F8 en T-T5) |
| `docs/` | Intake, projectplan + herplanning + backlog, ontwerpen, testplan, logs |
| `lang/nl*` | Nederlandse teksten van Laravel en Breeze |
| `tools/` | Scripts voor de PDF's, de backlog en het takenbord |

## Handige commando's

```
php artisan serve                 # app op http://127.0.0.1:8000
php artisan test                  # alle tests (moeten slagen voor elke commit)
php artisan migrate:fresh --seed  # database opnieuw vullen met testdata (wist alles)
php artisan audd:test bestand.mp3 # testscript voor Audd.io / de stub
vendor/bin/pint                   # code-opmaak volgens de Laravel-conventies
```

Testgebruikers (na de seeder): `jona@test.nl` en `test@test.nl`, wachtwoord `password`.

## Ontwerpkeuzes (uit het technisch ontwerp)

- Nummer koppelen aan plaat: **alternatief C**. Normaliseer de titels (kleine letters, tekst tussen haakjes weg, leestekens weg, "The " weg bij de artiest). Precies één plaat van dezelfde artiest met een gelijk album: automatisch opslaan. Meerdere: de gebruiker kiest. Geen: de melding "Deze plaat staat nog niet in je collectie" (aanbieden om toe te voegen is F9, Kan).
- In `listens` worden ook de herkende titel, artiest en album opgeslagen.
- Fragmenten worden **nooit** opgeslagen (AVG en auteursrecht). Het tijdelijke uploadbestand gaat direct naar Audd.io en wordt daarna altijd verwijderd.
