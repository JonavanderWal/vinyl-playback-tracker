# Sprekersnotities – eindpresentatie

Ongeveer 15 minuten plus vragen. De dia's staan in `eindpresentatie.pdf`. Per dia: wat ik vertel en hoe lang.

## Voorbereiding (voor de presentatie)

1. `php artisan serve` starten en http://127.0.0.1:8000 openen in Chrome. Controleer dat er internet is (Tailwind komt via een CDN).
2. In `.env`: `AUDD_STUB=true` en `AUDD_STUB_SCENARIO=match`.
3. Het mp3-fragment en `te-groot.wav` uit de map `testbestanden` klaarzetten.
4. Inloggen als `test@test.nl` / `password`. Die gebruiker heeft alleen Thriller, dus het fragment wordt meteen opgeslagen.

## Waar de presentatie over gaat

Afgesproken met mijn docent: vooral **hoe het proces is gegaan**, van begin tot einde, en **de keuzes** die ik heb gemaakt. De dia's volgen daarom de weken.

## Per dia

| Dia | Wat ik vertel | Tijd |
|---|---|---|
| 1 Titel | Wie ik ben, en dat ik laat zien hoe mijn proefexamen verliep. | 0:20 |
| 2 De opdracht | Wat de app doet, in twee zinnen. | 0:40 |
| 3 Het proces in zes weken | Het overzicht. Noem de twee dingen die tegenzaten: de ontwerpen te laat laten goedkeuren, en week 4 ziek. | 1:00 |
| 4 Week 1 | Intake voorbereid, projectplan, takenbord. De afspraken. De planning van 8 naar 6 weken. Het projectplan was op tijd akkoord. | 1:00 |
| 5 Week 2 | De ontwerpen en het testplan. De belangrijkste keuze: nummer ≠ plaat. Eerlijk vertellen: de ontwerpen en wireframes heb ik te laat laten goedkeuren. Wat dat betekende en wat ik ervan leer. | 1:30 |
| 6 Week 3 | Waarom ik met de API begon. Stub en mock uitleggen. De feedback over "nep-versie". | 1:15 |
| 7 Week 4 en 5 | Ziek, de herplanning en waarom F9 en F10 naar Kan gingen. Daarna bouwen. Eén of twee problemen vertellen, bijvoorbeeld de upload van 3,5 MB. Het overleg over AI. | 1:45 |
| 8 Week 6 | Afronden. De keuzes: wireframes niet aanpassen maar afwijkingen vastleggen, en geen nieuwe functies vlak voor de peer review. | 1:00 |
| 9 Demo | Zie het demoscript hieronder. | 3:00 |
| 10 Testen | Wat ik test en hoe. Wat ik leerde van de upload. | 1:00 |
| 11 Samenwerking en feedback | Per feedbackpunt wat ik ermee deed. | 1:00 |
| 12 Verbeterpunten | V1 tot V4, en dat ik ze met de docent bespreek. | 0:30 |
| 13 Terugblik | Wat goed ging en wat ik de volgende keer anders doe. Vertel dit in je eigen woorden; vul gerust een eigen punt aan. | 1:00 |
| 14 Vragen | | |

## Demoscript (± 3 minuten)

1. **Inloggen** als `test@test.nl`. Laat Mijn collectie zien (alleen Thriller).
2. **Fragment uploaden:** het mp3-fragment. Resultaat: "Herkend en opgeslagen" bij Thriller.
   - Zeg erbij: dit is de stub, die geeft altijd hetzelfde antwoord. De echte koppeling met Audd.io is gebouwd en met een mock getest; de test met de echte sleutel is taak 43.
3. **Foutmelding:** `te-groot.wav` uploaden → "Het bestand is te groot".
4. **Statistieken:** Thriller staat er nu bij.
5. Eventueel: uitloggen en laten zien dat `/records` dan naar het inlogscherm gaat.

**Als de demo misgaat:** laat de schermafbeeldingen zien in `docs/04-testen/schermafbeeldingen`.

## Mogelijke vragen

De antwoorden staan in de tabel "Keuzes die ik moet kunnen uitleggen" onderaan `docs/logs/projectlogboek.md`. Let vooral op:
- Wat is het verschil tussen een stub en een mock?
- Waarom is een nummer niet hetzelfde als een plaat?
- Hoe zorg je dat iemand alleen zijn eigen platen ziet?
- Waarom bewaar je het fragment niet?
- Waarom Tailwind via een CDN?
- Wat heb je met AI gedaan? (Eerlijk vertellen wat jij deed en wat de AI deed.)
- Waarom heb je de ontwerpen te laat laten goedkeuren, en wat doe je de volgende keer anders?
- Waarom ben je met de API begonnen en niet met de schermen?
- Hoe heb je de planning aangepast na de ziekteweek?
