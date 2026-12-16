# Sprekersnotities – eindpresentatie

Ongeveer 15 minuten plus vragen. De dia's staan in `eindpresentatie.pdf`. Per dia: wat ik vertel en hoe lang.

## Voorbereiding (voor de presentatie)

1. `php artisan serve` starten en http://127.0.0.1:8000 openen in Chrome. Controleer dat er internet is (Tailwind komt via een CDN).
2. In `.env`: `AUDD_STUB=true` en `AUDD_STUB_SCENARIO=match`.
3. Het mp3-fragment en `te-groot.wav` uit de map `testbestanden` klaarzetten.
4. Inloggen als `test@test.nl` / `password`. Die gebruiker heeft alleen Thriller, dus het fragment wordt meteen opgeslagen.

## Per dia

| Dia | Wat ik vertel | Tijd |
|---|---|---|
| 1 Titel | Wie ik ben en wat de app doet, in één zin. | 0:30 |
| 2 Wat heeft de gebruiker eraan? | Het probleem van een verzamelaar en wat de app oplost. | 1:00 |
| 3 Van plaat naar luistermoment | De vijf stappen. Het lastige punt: Audd.io herkent een nummer, geen plaat. | 1:30 |
| 4 Demo | Zie het demoscript hieronder. | 4:00 |
| 5 Het ontwerp | Wireframes eerst, goedgekeurd. Afwijkingen vastgelegd in hoofdstuk 8 van het functioneel ontwerp. De huisstijl. | 1:00 |
| 6 Techniek | Per onderdeel de keuze en waarom. Vooral de CDN: Windows blokkeerde Vite. | 1:00 |
| 7 Keuzes | Het koppelen (alternatief C), het fragment nooit bewaren, alleen eigen gegevens, de statistieken. | 1:30 |
| 8 Voor een ontwikkelaar | De klassen van de koppeling, de stub en de scenario's, het testscript. | 1:00 |
| 9 Hoe ik heb getest | 119 tests, 23 handmatig, peer review. Verschil tussen stub en mock. | 1:00 |
| 10 Uitkomst | Alles van Moet werkt. Wat niet getest is en waarom. | 0:45 |
| 11 Problemen | Twee of drie problemen kort vertellen: ziek, Vite, uploads. | 1:00 |
| 12 Verbeterpunten | V1 tot V4, en dat ik ze met de docent bespreek. | 0:45 |
| 13 Vragen | | |

## Demoscript (± 4 minuten)

1. **Inloggen** als `test@test.nl`. Laat Mijn collectie zien (alleen Thriller).
2. **Plaat toevoegen:** bijvoorbeeld Abbey Road, The Beatles, 1969. Laat ook kort de melding zien als je de titel leeg laat.
3. **Fragment uploaden:** het mp3-fragment. Resultaat: "Herkend en opgeslagen" bij Thriller.
   - Zeg erbij: dit is de stub, die geeft altijd hetzelfde antwoord. De echte koppeling met Audd.io is gebouwd en met een mock getest; de test met de echte sleutel is taak 43.
4. **Foutmelding:** `te-groot.wav` uploaden → "Het bestand is te groot".
5. **Statistieken:** Thriller staat er nu bij.
6. Eventueel: uitloggen en laten zien dat `/records` dan naar het inlogscherm gaat.

**Als de demo misgaat:** laat de schermafbeeldingen zien in `docs/04-testen/schermafbeeldingen`.

## Mogelijke vragen

De antwoorden staan in de tabel "Keuzes die ik moet kunnen uitleggen" onderaan `docs/logs/projectlogboek.md`. Let vooral op:
- Wat is het verschil tussen een stub en een mock?
- Waarom is een nummer niet hetzelfde als een plaat?
- Hoe zorg je dat iemand alleen zijn eigen platen ziet?
- Waarom bewaar je het fragment niet?
- Waarom Tailwind via een CDN?
- Wat heb je met AI gedaan? (Eerlijk vertellen wat jij deed en wat de AI deed.)
