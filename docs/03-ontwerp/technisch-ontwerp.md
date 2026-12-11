# Technisch ontwerp – Vinyl Playback Tracker

Gemaakt door: Jona van der Wal · Docent: Glenn · Versie 2 · Datum: 11 december 2026

## 1. Inleiding

In dit technisch ontwerp beschrijf ik hoe ik de Vinyl Playback Tracker bouw: de database, de klassen in de code, de koppeling met Audd.io, hoe ik een herkend nummer aan een plaat koppel en hoe ik zorg voor privacy en beveiliging. Wat de app doet voor de gebruiker, staat in het functioneel ontwerp.

Versie 1 is goedgekeurd door mijn docent. Wat er tijdens het bouwen is veranderd, staat in hoofdstuk 8.

## 2. Technologie

| Onderdeel | Keuze | Waarom |
|---|---|---|
| Framework | Laravel 13 (PHP 8.5) | Verplicht in de opdracht; heeft alles voor accounts, validatie en tests |
| Lokale omgeving | Laravel Herd | Draait PHP en Laravel op Windows zonder extra installatie |
| Database | SQLite | Eenvoudig op te zetten (één bestand) en genoeg voor deze app |
| Schermen | Blade met Tailwind CSS en Alpine.js, geladen via een CDN | Geen extra JavaScript-framework en geen build-stap nodig om de app te bekijken |
| Taal | Nederlands, met de taalbestanden van Laravel (`lang/nl`) | Breeze en Laravel zijn in het Engels; met taalbestanden hoef ik hun code niet aan te passen |
| Inloggen | Laravel Breeze (Blade) | Kant-en-klare schermen voor registreren, inloggen en profiel |
| HTTP-verzoeken | Laravel HTTP Client | Om fragmenten naar Audd.io te sturen; makkelijk na te bootsen in tests |
| Testen | PHPUnit met `Http::fake()` | Unit- en feature-tests zonder echte verzoeken naar Audd.io |
| Versiebeheer | Git en GitHub | Een branch per taak, openbare repository zodat mijn docent alles kan inzien |

## 3. Databaseontwerp (ERD)

```mermaid
erDiagram
    USERS ||--o{ RECORDS : "heeft"
    USERS ||--o{ LISTENS : "heeft"
    RECORDS ||--o{ LISTENS : "wordt gedraaid in"

    USERS {
        bigint id PK
        string name
        string email UK
        string password "gehasht met bcrypt"
        timestamp created_at
        timestamp updated_at
    }
    RECORDS {
        bigint id PK
        bigint user_id FK
        string title
        string artist
        smallint release_year "optioneel"
        string genre "optioneel"
        string condition "optioneel: nieuw, zeer_goed, goed, redelijk, slecht"
        timestamp created_at
        timestamp updated_at
    }
    LISTENS {
        bigint id PK
        bigint user_id FK
        bigint record_id FK
        string recognized_title "titel volgens Audd.io"
        string recognized_artist "artiest volgens Audd.io"
        string recognized_album "album volgens Audd.io, optioneel"
        timestamp listened_at
        timestamp created_at
        timestamp updated_at
    }
```

**Toelichting**

- Een **gebruiker** heeft veel **platen** en veel **luistermomenten**.
- Een **luistermoment** hoort altijd bij één plaat. Wordt een plaat verwijderd, dan worden de luistermomenten ook verwijderd (`cascadeOnDelete`).
- In `listens` sla ik ook op wat Audd.io herkende (titel, artiest, album). Zo kan ik later zien welk nummer er gedraaid is, ook als de gebruiker de plaat aanpast.
- `user_id` staat ook in `listens`, zodat ik luistermomenten altijd direct op de gebruiker kan filteren. Dat maakt de statistieken eenvoudig en veilig.
- De statistieken sla ik niet op: ik bereken ze uit `listens` (aantal per plaat en per artiest).
- Indexen: `records(user_id, artist)` voor het zoeken van een plaat bij een herkend nummer, en `listens(user_id, record_id)` voor de statistieken.
- Geluidsfragmenten staan **niet** in de database (zie hoofdstuk 7).

## 4. Klassendiagram (UML)

```mermaid
classDiagram
    direction LR

    class User {
        +int id
        +string name
        +string email
        +records() HasMany
        +listens() HasMany
    }
    class Record {
        +int id
        +int user_id
        +string title
        +string artist
        +int release_year
        +string genre
        +string condition
        +user() BelongsTo
        +listens() HasMany
    }
    class Listen {
        +int id
        +int user_id
        +int record_id
        +string recognized_title
        +string recognized_artist
        +string recognized_album
        +datetime listened_at
        +user() BelongsTo
        +record() BelongsTo
    }
    class RecordController {
        +index() View
        +create() View
        +store(StoreRecordRequest) Redirect
        +edit(Record) View
        +update(UpdateRecordRequest, Record) Redirect
        +destroy(Record) Redirect
    }
    class RecognitionController {
        +create() View
        +store(UploadFragmentRequest) Redirect
        +result(Request) View
        +choose(Request) Redirect
        -saveListen(User, Record, recognition) array
    }
    class StatisticsController {
        +index(Request, RecordMatcher) View
        -topArtists(Collection, RecordMatcher) Collection
        -top(Collection) Collection
    }
    class RecordPolicy {
        +view(User, Record) bool
        +update(User, Record) bool
        +delete(User, Record) bool
    }
    class AuddClient {
        -string token
        -string url
        -int timeout
        -bool stub
        +recognize(path, filename) RecognitionResult
        +parse(data) RecognitionResult
    }
    class RecognitionResult {
        +bool matched
        +string artist
        +string title
        +string album
        +string releaseDate
        +string label
        +releaseYear() int
    }
    class RecordMatcher {
        +findCandidates(User, RecognitionResult) Collection
        +normalize(string) string
        +normalizeArtist(string) string
    }
    class AuddStub {
        +register(scenario) void
        +response(scenario)
        +fixture(name) array
    }
    class AuddException {
        +int errorCode
    }
    class AuddUnavailableException

    User "1" --> "*" Record
    User "1" --> "*" Listen
    Record "1" --> "*" Listen
    RecordController ..> Record
    RecordController ..> RecordPolicy
    RecognitionController ..> AuddClient
    RecognitionController ..> RecordMatcher
    RecognitionController ..> Listen
    StatisticsController ..> Record
    StatisticsController ..> RecordMatcher
    AuddClient ..> RecognitionResult : maakt
    AuddClient ..> AuddException : gooit
    AuddException <|-- AuddUnavailableException
    RecordMatcher ..> Record
    AuddStub ..> AuddClient : vervangt Audd.io voor
```

**Toelichting**

- **Models** (`User`, `Record`, `Listen`) horen bij de tabellen uit het ERD.
- **Controllers** verwerken de verzoeken van de schermen. Invoer controleer ik met **Form Requests** (`StoreRecordRequest`, `UpdateRecordRequest`, `UploadFragmentRequest`).
- **`RecordPolicy`** bepaalt dat een gebruiker alleen zijn eigen platen mag zien, wijzigen en verwijderen.
- **`AuddClient`**, **`RecognitionResult`**, de exceptions en **`AuddStub`** regelen de herkenning (zie hoofdstuk 5).
- **`RecordMatcher`** zoekt bij een herkend nummer de passende platen in de collectie (zie hoofdstuk 6).
- **`StatisticsController`** telt de luistermomenten per plaat en per artiest (zie 8.2).

## 5. Koppeling met Audd.io

### 5.1 Het verzoek

De app stuurt het fragment met een **POST-verzoek** naar `https://api.audd.io/`, als `multipart/form-data`:

| Veld | Inhoud |
|---|---|
| `file` | Het geluidsfragment (mp3, wav of m4a) |
| `api_token` | Mijn API-sleutel uit `.env` (`AUDD_API_TOKEN`) |

De app wacht maximaal 15 seconden op een antwoord (`AUDD_TIMEOUT`).

### 5.2 De JSON-response

Audd.io geeft altijd JSON terug. Er zijn drie vormen:

**Nummer herkend**

```json
{
    "status": "success",
    "result": {
        "artist": "Michael Jackson",
        "title": "Billie Jean",
        "album": "Thriller",
        "release_date": "1982-11-30",
        "label": "Epic",
        "timecode": "00:56",
        "song_link": "https://lis.tn/BillieJean"
    }
}
```

**Geen nummer herkend**

```json
{ "status": "success", "result": null }
```

**Fout van Audd.io** (bijvoorbeeld een ongeldige API-sleutel)

```json
{
    "status": "error",
    "error": { "error_code": 900, "error_message": "Wrong API token (check the api_token parameter)." }
}
```

### 5.3 Hoe ik de response verwerk

De klasse `AuddClient` zet het antwoord om in een `RecognitionResult` of gooit een exception:

| Antwoord | Resultaat in de code | Melding voor de gebruiker |
|---|---|---|
| `status: success` met `result` | `RecognitionResult` met `matched = true`, artiest, titel, album en jaar | Verder naar het koppelen aan een plaat |
| `status: success` met `result: null` | `RecognitionResult` met `matched = false` | "Geen nummer herkend…" |
| `status: error` | `AuddException` met de foutcode | "De herkenning is nu niet beschikbaar…" (de foutcode komt in het log) |
| `result` zonder artiest of titel | `AuddException` | "De herkenning is nu niet beschikbaar…" |
| Geen JSON, of onbekende vorm | `AuddException` | "De herkenning is nu niet beschikbaar…" |
| Geen verbinding, time-out of serverfout (5xx) | `AuddUnavailableException` | "De herkenning is nu niet beschikbaar…" |
| Geen API-sleutel ingesteld | `AuddException`, er wordt niets verstuurd | "De herkenning is nu niet beschikbaar…" |

Uit `release_date` haal ik het jaar (`1982-11-30` wordt `1982`), zodat ik het kan gebruiken bij het toevoegen van een plaat.

### 5.4 Stub en mock

Mijn docent gaf aan dat ik Audd.io lokaal kan nabootsen. Daarvoor gebruik ik twee bekende soorten testvervangers (*test doubles*):

- **Stub**: een vervanger die op een verzoek een **vast, vooraf bepaald antwoord** teruggeeft. Hij controleert niets; hij zorgt alleen dat de code iets terugkrijgt.
- **Mock**: een vervanger die ook vaste antwoorden kan geven, maar daarnaast **controleert of hij op de juiste manier is aangeroepen**, bijvoorbeeld of het bestand en de API-sleutel zijn meegestuurd. Klopt dat niet, dan faalt de test.

In de app gebruik ik een **stub** (`AuddStub`). Die vangt verzoeken naar Audd.io af en geeft een vast antwoord terug uit `resources/audd-stub/`. De code van de app is precies hetzelfde; alleen de instelling in `.env` verschilt:

| Instelling | Werking |
|---|---|
| `AUDD_STUB=true` | Geen echt verzoek; het antwoord komt uit de bestanden met vaste antwoorden |
| `AUDD_STUB_SCENARIO=match` | Nummer herkend (`match.json`) |
| `AUDD_STUB_SCENARIO=no_album` | Nummer herkend, maar zonder album (`no_album.json`); zo test ik dat de gebruiker zelf een plaat kiest |
| `AUDD_STUB_SCENARIO=no_match` | Geen match (`no_match.json`) |
| `AUDD_STUB_SCENARIO=error` | Foutmelding van Audd.io (`error.json`) |
| `AUDD_STUB_SCENARIO=unavailable` | Audd.io niet bereikbaar (geen verbinding) |
| `AUDD_STUB=false` | Het echte Audd.io met de API-sleutel uit `AUDD_API_TOKEN` |

Zo kan ik tijdens het bouwen controleren of ik het juiste antwoord terugkrijg en of er een foutmelding komt als dat niet zo is, zonder API-sleutel en zonder gratis verzoeken te verbruiken. Aan het einde maak ik een gratis API-sleutel aan, zet ik `AUDD_STUB=false` en test ik de echte koppeling.

Met het testscript stuur ik één fragment naar Audd.io (of de stub) en zie ik het resultaat:

```
php artisan audd:test pad/naar/fragment.mp3
```

In de geautomatiseerde tests gebruik ik dezelfde vaste antwoorden met `Http::fake()` (stub). Met `Http::assertSent()` controleer ik daarnaast welk verzoek er naar Audd.io is gestuurd: dat maakt het een **mock**. Met `Http::preventStrayRequests()` faalt een test als er toch een echt verzoek zou gaan. De tests doen dus nooit echte verzoeken.

## 6. Van herkend nummer naar plaat

Audd.io herkent een **nummer**, geen **plaat**. Hetzelfde nummer kan op meerdere platen staan (album, single, verzamelalbum), en de albumnaam van Audd.io is niet altijd gelijk aan wat de gebruiker heeft ingevuld (bijvoorbeeld "Thriller (25th Anniversary Edition)" tegenover "Thriller"). Ik heb daarom drie manieren uitgewerkt.

### 6.1 Alternatieven

**A. Automatisch koppelen op artiest en album**
De app zoekt een plaat van de gebruiker met dezelfde artiest en albumtitel en koppelt het luistermoment automatisch. Is er geen of meer dan één, dan krijgt de gebruiker een melding.

**B. De gebruiker kiest altijd zelf**
De app laat alle platen van de herkende artiest zien en de gebruiker klikt op de juiste plaat.

**C. Combinatie: automatisch als het zeker is, anders kiest de gebruiker**
De app zoekt platen met dezelfde artiest en een albumtitel die erop lijkt (na het "normaliseren" van de tekst, zie 6.3). Is er precies één, dan wordt het luistermoment automatisch opgeslagen. Zijn er meerdere, dan kiest de gebruiker. Is er geen, dan biedt de app aan de plaat toe te voegen.

### 6.2 Vergelijking en keuze

| | A. Automatisch | B. Gebruiker kiest | C. Combinatie |
|---|---|---|---|
| Gebruiksgemak | Hoog: geen extra klik | Laag: altijd een extra klik | Hoog: alleen een klik als het nodig is |
| Betrouwbaarheid | Middel: gaat mis bij afwijkende albumnamen of dubbele platen | Hoog: de gebruiker weet het zeker | Hoog: twijfel gaat naar de gebruiker |
| Sluit aan op de opdracht ("automatisch een luistermoment aanmaken") | Ja | Nee, nooit automatisch | Ja, in de meeste gevallen |
| Haalbaarheid | ± 3 uur | ± 3 uur | ± 5 uur |

**Mijn keuze: C.** Het luistermoment wordt in de meeste gevallen automatisch aangemaakt, zoals de opdracht vraagt, en bij twijfel slaat de app geen verkeerde plaat op. Het kost ongeveer 2 uur meer dan A of B, maar dat past in week 5 (4 uur gepland voor deze taak). Loopt de planning uit, dan kan ik terugvallen op A: dat is een deel van C, dus er gaat geen werk verloren.

### 6.3 Normaliseren van titels

Voordat ik vergelijk, maak ik titels en artiesten "schoon" in de `RecordMatcher`:

- alles in kleine letters en spaties aan begin en eind weg;
- tekst tussen haakjes weg: "Thriller (Remastered)" wordt "thriller";
- leestekens weg en dubbele spaties samenvoegen;
- "The " aan het begin van een artiestennaam weg: "The Beatles" en "Beatles" zijn gelijk.

Geeft Audd.io geen album terug, dan zoek ik alleen op artiest. Dan zijn er vaker meerdere platen en kiest de gebruiker.

### 6.4 Als de plaat nog niet in de collectie staat

Ook hiervoor heb ik alternatieven bekeken:

| | Alleen een melding | Aanbieden om toe te voegen | Automatisch toevoegen |
|---|---|---|---|
| Werking | "Deze plaat staat niet in je collectie" | Formulier met titel, artiest en jaar al ingevuld; na opslaan wordt het luistermoment gekoppeld | De app maakt zelf een plaat aan |
| Voordeel | Weinig werk (± 1 uur) | Snel voor de gebruiker, en hij houdt controle | Geen extra handeling |
| Nadeel | Gebruiker moet alles zelf invullen en opnieuw uploaden | Meer werk (± 3 uur) | Platen in de collectie die de gebruiker misschien niet heeft (bijvoorbeeld een nummer van de radio) |

**Mijn keuze: aanbieden om toe te voegen** (eis F9). Na de herplanning (week 4 ziek) heeft F9 prioriteit Kan: ik bouw eerst de melding en het aanbieden alleen als er tijd over is. De gegevens van Audd.io bewaar ik tijdelijk in de sessie, zodat het formulier al is ingevuld en het luistermoment na het opslaan direct gekoppeld wordt. Is er te weinig tijd, dan bouw ik eerst alleen de melding; die is ook nodig als de gebruiker "Overslaan" kiest.

## 7. Privacy en beveiliging

### 7.1 Welke gegevens ik opsla

| Gegeven | Waarom | Waar |
|---|---|---|
| Naam, e-mailadres | Account en inloggen | `users` |
| Wachtwoord | Inloggen; alleen als hash (bcrypt), nooit leesbaar | `users` |
| Platen (titel, artiest, jaar, genre, conditie) | De collectie van de gebruiker | `records` |
| Luistermomenten (wat, wanneer) | Voor de geschiedenis en statistieken | `listens` |
| Sessie | Ingelogd blijven | `sessions` |

Ik sla **niet** op: de geluidsfragmenten, IP-adressen in eigen tabellen, of andere persoonlijke gegevens. Ik vraag alleen wat nodig is (dataminimalisatie).

### 7.2 Iedere gebruiker ziet alleen zijn eigen gegevens

- Alle schermen behalve inloggen en registreren zitten achter de `auth`-middleware.
- Lijsten en statistieken haal ik altijd op via de ingelogde gebruiker, bijvoorbeeld `auth()->user()->records()`, nooit via alle records.
- Voor één plaat (bekijken, bewerken, verwijderen) controleert de `RecordPolicy` of de plaat van de gebruiker is. Zo niet, dan krijgt hij een **403**-foutpagina.
- Bij het koppelen van een luistermoment zoekt de `RecordMatcher` alleen in de platen van de ingelogde gebruiker.
- Ik test dit met feature-tests: gebruiker B mag de plaat van gebruiker A niet zien, wijzigen of verwijderen.

### 7.3 API-sleutel

- De API-sleutel staat alleen in `.env` (`AUDD_API_TOKEN`) en wordt gelezen via `config/services.php`.
- `.env` staat in `.gitignore` en komt dus nooit in Git. In `.env.example` staat de sleutel leeg.
- De sleutel wordt nooit naar de browser gestuurd en niet getoond in foutmeldingen.

### 7.4 Toegestane bestanden

Het fragment wordt gecontroleerd in `UploadFragmentRequest` voordat er iets naar Audd.io gaat:

| Regel | Waarde | Waarom |
|---|---|---|
| Verplicht | ja | Zonder bestand valt er niets te herkennen |
| Type | mp3, wav, m4a (gecontroleerd op de inhoud, niet alleen de extensie) | Gangbare audioformaten die Audd.io ondersteunt |
| Grootte | maximaal 10 MB | Genoeg voor een fragment van 10–20 seconden; voorkomt misbruik en lange uploads |

### 7.5 Hoe lang ik fragmenten bewaar

Een fragment wordt alleen tijdelijk opgeslagen tijdens het verzoek. Direct nadat het naar Audd.io is gestuurd, verwijder ik het, **ook als de herkenning mislukt**. Er staan dus nooit fragmenten op de server of in de database.

### 7.6 Overige beveiliging

- **CSRF**: alle formulieren hebben een CSRF-token (standaard in Laravel).
- **XSS**: Blade ontsnapt alle tekst met `{{ }}`, dus ingevulde titels kunnen geen script uitvoeren.
- **SQL-injectie**: ik gebruik Eloquent en de query builder met parameters, geen losse SQL met invoer.
- **Validatie**: alle invoer wordt gecontroleerd, de formulieren via Form Requests.
- **Wachtwoorden**: gehasht met bcrypt; Breeze heeft wachtwoordregels en een limiet op mislukte inlogpogingen.

### 7.7 Wet- en regelgeving

**AVG (Algemene verordening gegevensbescherming)**
De app verwerkt persoonsgegevens (naam, e-mailadres en luistergedrag), dus de AVG geldt. Wat ik daarvoor doe:

- **Doelbinding en minimalisatie**: ik sla alleen op wat nodig is om de app te laten werken (7.1).
- **Beveiliging**: wachtwoorden gehasht, toegang alleen tot eigen gegevens, API-sleutel niet in Git (7.2–7.6).
- **Recht op verwijdering**: de gebruiker kan zijn account verwijderen via zijn profiel (Breeze). Dan worden ook zijn platen en luistermomenten verwijderd (`cascadeOnDelete`).
- **Delen met derden**: het fragment gaat naar Audd.io, een externe dienst. Ik stuur alleen het geluid, geen naam of e-mailadres.

Omdat dit een proefexamen is en de app niet echt gebruikt wordt, werk ik met testgegevens. Bij echt gebruik zou er ook een privacyverklaring en een verwerkersovereenkomst met Audd.io nodig zijn.

**Auteursrecht op muziekfragmenten**
Muziek is auteursrechtelijk beschermd. Een fragment opnemen voor eigen gebruik en laten herkennen mag, maar het bewaren of verspreiden van fragmenten niet zonder toestemming. Daarom:

- bewaar ik geen fragmenten (7.5);
- deel ik fragmenten met niemand behalve Audd.io, en alleen om het nummer te herkennen;
- sla ik alleen de gegevens over het nummer op (titel, artiest, album), geen geluid.

## 8. Wijzigingen tijdens het bouwen

Tijdens het bouwen heb ik een paar dingen anders gedaan of toegevoegd. Het ontwerp hierboven is daarop bijgewerkt.

| Wijziging | Waarom |
|---|---|
| **Tailwind en Alpine via een CDN** in plaats van een build met Vite | Windows blokkeerde een onderdeel van Vite. Met een CDN is er geen build-stap nodig. Nadeel: je hebt internet nodig om de opmaak te zien. |
| **Taalbestanden** voor de teksten van Laravel en Breeze | Zie 8.1. |
| **Resultaat in de sessie** | De uitkomst van een herkenning staat tijdelijk in de sessie. Zo kan de gebruiker een plaat kiezen zonder het fragment opnieuw te uploaden, en slaat het verversen van de pagina niet nog een luistermoment op. |
| **Stub-scenario `no_album`** | Hiermee kan ik het scherm testen waarop de gebruiker zelf een plaat kiest. |
| **`php/uploads.ini`** | PHP staat standaard uploads tot 2 MB toe, terwijl een fragment 10 MB mag zijn. `php artisan serve` laadt dit bestand via de `AppServiceProvider`, en geeft ook de tijdelijke map van Windows door. Op een andere webserver moet je `upload_max_filesize` en `post_max_size` zelf instellen. |
| **Tijdzone Europe/Amsterdam** | Laravel gebruikt standaard UTC. Dan zou de tijd van een luistermoment een of twee uur verkeerd staan. |
| **Statistieken via de platen** | De `StatisticsController` haalt de eigen platen op met het aantal luistermomenten erbij, en gebruikt de `RecordMatcher` voor de namen van artiesten. Zie 8.2. |
| **Eigen logo** | Het Laravel-logo is vervangen door een getekende vinylplaat (SVG) met de naam "Vinyl Playback", zoals in de wireframes. Een SVG is scherp op elke grootte en er is geen los afbeeldingsbestand nodig. |

### 8.1 Waarom taalbestanden?

De app is helemaal in het Nederlands, maar de teksten staan op twee plekken:

- **Teksten van Laravel en Breeze** vertaal ik met taalbestanden in `lang/nl`. Breeze zet teksten in de code als `__('Remember me')`. Laravel zoekt die tekst op in `lang/nl.json` en toont de vertaling. Sommige teksten, zoals de foutpagina's en "Deze gegevens kloppen niet", staan in de map `vendor`. Die code mag ik niet aanpassen, want die wordt bij een update overschreven.
- **Mijn eigen schermen** heb ik direct in het Nederlands geschreven. De app heeft maar één taal, dus een taalbestand zou daar alleen extra werk zijn. Moet de app later ook in het Engels, dan moet ik die schermen nog ombouwen.

### 8.2 Hoe ik de statistieken bereken

- **Alleen eigen gegevens:** ik begin bij de platen van de ingelogde gebruiker (`$request->user()->records()`). Met `withCount('listens')` telt de database het aantal luistermomenten per plaat. Platen die nooit zijn gedraaid, doen niet mee.
- **Artiest van de plaat:** ik tel op de artiest die de gebruiker zelf bij de plaat heeft ingevuld, niet op de naam die Audd.io teruggeeft. Dan klopt de statistiek met de collectie, ook als de gebruiker een plaat later aanpast.
- **Schrijfwijzen samen:** "Beatles" en "The Beatles" tel ik als één artiest. Daarvoor gebruik ik `normalizeArtist()` van de `RecordMatcher`, zodat die regels maar op één plek staan. Op het scherm staat de naam van de meest gedraaide plaat van die artiest.
- **Gelijk aantal:** dan staan ze op alfabet. Zo is de volgorde altijd hetzelfde en goed te testen.
- **Staafjes:** gewone HTML met een breedte in procenten. De bovenste plaat is 100% en de andere staan daarmee in verhouding. Een grafiekbibliotheek is hiervoor niet nodig.
