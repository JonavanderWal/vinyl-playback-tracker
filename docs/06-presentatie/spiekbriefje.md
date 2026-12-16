# Spiekbriefje – eindpresentatie Vinyl Playback Tracker

## 1. Wat ik heb gebruikt

### Techniek
| Wat | Waarvoor |
|---|---|
| **Laravel 13** (PHP 8.5) | Het framework van de app |
| **Laravel Herd** | PHP draaien op Windows |
| **SQLite** | De database: één bestand, niets in te stellen |
| **Laravel Breeze** (Blade) | Registreren, inloggen en profiel |
| **Tailwind CSS en Alpine.js via een CDN** | Opmaak en een beetje JavaScript, zonder build (Vite werd geblokkeerd door Windows) |
| **Audd.io-API** | Muziek herkennen uit een fragment |
| **Stub en mock** (`Http::fake()`) | Audd.io nabootsen in de app en de tests |
| **PHPUnit** | 119 geautomatiseerde tests |
| **Laravel Pint** | Code-opmaak volgens de Laravel-conventies |

### Werkwijze en hulpmiddelen
| Wat | Waarvoor |
|---|---|
| **Git en GitHub** | Versiebeheer, een branch per taak (38 branches) |
| **GitHub Projects** | Takenbord met To do, Doing en Done |
| **GitHub CLI** + `tools/projectplan.py` | Het takenbord automatisch gelijkzetten met de backlog |
| **Mermaid** | Diagrammen als tekst (use case, activiteiten, ERD, klassen) |
| **`tools/md2pdf.py`** (Microsoft Edge) | Documenten van Markdown naar PDF |
| **Claude (Claude Code)** | AI-assistent, met `CLAUDE.md` als projectcontext. Alles staat in het AI-logboek |
| **Google Chrome** | Handmatig testen |

### Mijn documenten
| Map | Wat erin staat |
|---|---|
| `docs/01-intake` | Voorbereiding en verslag van het intakegesprek |
| `docs/02-projectplan` | Projectplan, herplanning en backlog |
| `docs/03-ontwerp` | Functioneel en technisch ontwerp (versie 2), wireframes, diagrammen |
| `docs/04-testen` | Testplan, handmatige tests, testrapport, schermafbeeldingen |
| `docs/05-verbetervoorstellen` | Verbeterdocument (V1–V4) |
| `docs/06-presentatie` | Dia's, sprekersnotities, dit spiekbriefje |
| `docs/07-reflectie` | Peer review gegeven en ontvangen |
| `docs/logs` | Overleglog, projectlogboek, AI-logboek |

### Cijfers om te onthouden
- **6 weken**, waarvan week 4 ziek
- **46 taken** op het takenbord
- **119** geautomatiseerde tests en **23** handmatige tests, allemaal geslaagd
- **66** scenario's in het testplan: 60 geslaagd, 1 deels (de echte sleutel), 5 niet getest (F9 en F10, niet gebouwd)
- Peer review van Arend: **8× Goed**, 1× Kan beter
- **4** verbeterpunten, samen ± 7 uur

## 2. Vragen die je kunt verwachten

### Over het proces
| Vraag | Kort antwoord |
|---|---|
| Hoe ging het proces? | Week 1 intake en plan, week 2 ontwerp en testplan, week 3 eerst de API, week 4 ziek, week 5 herplannen en bouwen, week 6 afronden en testen. |
| Waarom heb je de ontwerpen te laat laten goedkeuren? | *Vertel eerlijk hoe het kwam.* Wat ik leerde: de volgende keer lever ik ze eerder in, voor ik verder ga. |
| Wat deed je na de ziekteweek? | Een herplanning: het werk van week 4 en 5 samen in week 5, en F9 en F10 van Zou naar Kan. Dat heb ik zelf voorgesteld in het overleg. |
| Waarom begon je met de API? | Dat is het moeilijkste en belangrijkste deel. Zo wist ik vroeg of het werkte. |
| Hoe heb je je voortgang bijgehouden? | Takenbord op GitHub, backlog, projectlogboek per week en de overleglog. |
| Hoe werk je met branches? | Per taak een branch vanaf `main`. Als de taak af is en de tests slagen: `git merge --no-ff` in `main` en daarna `main` en de branch pushen. Geen pull requests, want ik werk alleen. |

### Over keuzes en techniek
| Vraag | Kort antwoord |
|---|---|
| Waarom is een nummer niet hetzelfde als een plaat? | Een nummer kan op meerdere platen staan. Audd.io herkent alleen het nummer. Daarom vergelijk ik artiest én album. |
| Hoe koppel je een nummer aan een plaat? | Eerst normaliseren (kleine letters, geen haakjes of leestekens, "The" weg). Eén plaat past: opslaan. Meerdere: de gebruiker kiest. Geen: een melding. |
| Wat is het verschil tussen een stub en een mock? | Een stub geeft vaste antwoorden. Een mock controleert ook hoe hij is aangeroepen. |
| Waarom gebruik je de stub in de demo? | Met mijn docent afgesproken dat de echte sleutel pas aan het einde komt (taak 43). Het verzoek naar Audd.io is met een mock getest. |
| Waarom elke keer hetzelfde antwoord? | De stub luistert niet naar het geluid, maar kijkt naar `AUDD_STUB_SCENARIO` in `.env`. |
| Hoe zie je alleen je eigen platen? | Platen altijd via de ingelogde gebruiker ophalen, en de `RecordPolicy` geeft 403 bij de plaat van een ander. |
| Waarom bewaar je het fragment niet? | Niet nodig, muziek is auteursrechtelijk beschermd en er kunnen stemmen op staan (AVG). Het wordt altijd verwijderd, ook bij een fout. |
| Waar staat de API-sleutel? | In `.env`, en die staat niet in Git. Gecontroleerd met `git ls-files`. |
| Waarom Tailwind via een CDN? | Windows blokkeerde een onderdeel van Vite. Met een CDN is geen build nodig. |
| Waarom SQLite? | Eén bestand, niets in te stellen, genoeg voor deze app. |
| Hoe bereken je de statistieken? | De database telt per plaat de luistermomenten van de gebruiker. Platen van dezelfde artiest tel ik samen. Niets opgeslagen, dus het klopt altijd. |
| Waarom wijkt de app af van de wireframes? | Bewuste keuzes tijdens het bouwen. Die staan met de reden in hoofdstuk 8 van het functioneel ontwerp. De wireframes zelf blijven zoals ze zijn goedgekeurd. |

### Over testen
| Vraag | Kort antwoord |
|---|---|
| Hoe heb je getest? | 119 geautomatiseerde tests (unit en feature, met stub en mock), 23 handmatige tests in Chrome, en een peer review. |
| Vond je fouten? | Geen fouten in de scenario's. Wel verbeterpunten, zoals het lege formulier na de herkenning. |
| Wat leerde je van het testen? | Tests met een nagemaakt bestand vinden niet alles. Een echte upload van 3,5 MB mislukte, terwijl de tests slaagden. |
| Wat is niet getest? | F9 en F10 (niet gebouwd) en de echte Audd.io-sleutel (taak 43). |

### Over samenwerking, feedback en AI
| Vraag | Kort antwoord |
|---|---|
| Welke feedback kreeg je van je docent? | Datum en "Akkoord" uit het projectplan, de termen stub en mock, de AI eerst vragen laten stellen, en de ontwerpen waren te laat. |
| Wat vond Arend? | 8× Goed. Kan beter: het lege formulier na de herkenning. Hij moest zelf een `.env` maken; nu staan de installatiestappen in de README. |
| Welke feedback gaf jij Arend? | Goede rechten per rol en veel tests. Tips: dubbele code samenvoegen, kleinere commits, en een vraag: de trainer van het andere team kan een uitslag overschrijven. |
| Hoe heb je AI gebruikt? | Voor code, documenten en uitleg. Met `CLAUDE.md` als context, en de AI stelde eerst vragen aan mij. De keuzes en het testen deed ik zelf. Alles staat in het AI-logboek. |
| Kun je deze code uitleggen? | Neem `RecordMatcher` (koppelen), `AuddClient` (de API) of `RecordPolicy` (eigen gegevens). |

## 3. Als de demo misgaat
- Tailwind laadt niet: controleer het internet.
- Herkenning lukt niet: zet `AUDD_STUB=true` en `AUDD_STUB_SCENARIO=match` in `.env`. De app pakt het meteen op.
- Laat anders de schermafbeeldingen zien in `docs/04-testen/schermafbeeldingen`.
