# Vinyl Playback Tracker

Vinyl Playback Tracker is een webapp voor muziekliefhebbers die vinylplaten verzamelen en draaien. Je uploadt een kort geluidsfragment van de plaat die speelt. De app herkent het nummer via de API van [Audd.io](https://audd.io), zoekt de juiste plaat in je collectie en slaat een luistermoment op. Zo zie je welke platen je het vaakst draait.

Ik bouw deze app alleen, in 6 weken, als proefexamen, en lever hem op aan mijn docent. Ik gebruik Laravel (PHP), Blade en Tailwind.

## Mappen

| Map | Wat erin staat |
|---|---|
| `docs/01-intake` | Mijn voorbereiding en verslag van het intakegesprek |
| `docs/02-projectplan` | Mijn projectplan, herplanning en backlog |
| `docs/03-ontwerp` | Functioneel en technisch ontwerp |
| `docs/04-testen` | Testplan en testrapport |
| `docs/05-verbetervoorstellen` | Verbeterdocument |
| `docs/06-presentatie` | Tussentijdse demo en eindpresentatie |
| `docs/07-reflectie` | Reflectieverslag en peer review |
| `docs/logs` | Overleglog en projectlogboek (wat ik per week deed, problemen en oplossingen) |
| `tools/` | Scripts voor de PDF's, de backlog en het takenbord |
| `CLAUDE.md`, `AGENTS.md` | Projectcontext voor een AI-assistent (doel, stand van zaken, afspraken, werkwijze) |

## Audd.io testen zonder API-sleutel

In `.env` kan ik een stub van Audd.io aanzetten. De app stuurt dan geen echt verzoek, maar krijgt een vast vast antwoord terug uit `resources/audd-stub`.

```
AUDD_STUB=true
AUDD_STUB_SCENARIO=match   # match, no_album, no_match, error of unavailable
```

Met mijn testscript stuur ik één fragment naar Audd.io (of naar de stub) en zie ik wat er terugkomt:

```
php artisan audd:test pad/naar/fragment.mp3
```

Zodra ik een API-sleutel heb, zet ik die in `AUDD_API_TOKEN` en `AUDD_STUB` op `false`.

## Tests draaien

```
php artisan test
```

De tests doen nooit echte verzoeken naar Audd.io. Ze testen alle situaties: nummer herkend, geen match, foutmelding van Audd.io en Audd.io niet bereikbaar.
