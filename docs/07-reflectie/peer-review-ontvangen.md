# Peer review ontvangen – Vinyl Playback Tracker

Feedback van: Arend Zaag (medestudent) · Op: mijn repository `vinyl-playback-tracker` · Besproken op: 15-12-2026

## Hoe het ging

- Arend en ik hebben elkaars repository bekeken met dezelfde checklist uit "Proefexamen – templates en hulpbronnen".
- Hij heeft mijn app zelf geïnstalleerd en uitgeprobeerd. Zijn feedback kreeg ik als Word-document.
- Op 15 december 2026 hebben we de reviews samen besproken.
- Mijn review van zijn werk staat in `peer-review-gegeven.md`.

## De feedback van Arend

| Onderwerp | Oordeel | Voorbeeld en tip van Arend |
|---|---|---|
| Werking | Goed | Opstarten lukte niet meteen: hij moest eerst zelf een `.env` aanmaken. Daarna werkte alles: plaat toevoegen, fragment uploaden en het luistermoment wordt opgeslagen. |
| Ontwerp | Goed | De schermen lijken goed op de wireframes. Alleen het sleepvak bij uploaden mist: het is nu een gewone knop. |
| Leesbaarheid | Goed | Alles is in het Nederlands en de knoppen en meldingen zijn duidelijk. Hij wist meteen wat hij moest doen. |
| Eenvoud | Kan beter | Na het herkennen moet je bij Plaat toevoegen alles zelf intypen, terwijl de app de titel en artiest al weet. Dat mag automatisch. |
| Codeconventies | Goed | De code ziet er netjes en overzichtelijk uit, alles staat op een logische plek. |
| Tests | Goed | Er zijn veel tests en ze slagen allemaal. Ook de foutmeldingen kloppen, bijvoorbeeld bij een te groot bestand. |
| Beveiliging | Goed | Zonder inloggen kom je nergens in en je ziet alleen je eigen platen. Een tekstbestand met .mp3 erachter wordt geweigerd. |
| Versiebeheer | Goed | Duidelijke commitberichten in het Nederlands, je kunt goed volgen wat er per stap is gedaan. |
| Goed gedaan | – | Dankzij de stub werkt alles zonder API-sleutel, dus hij kon het meteen uitproberen. De statistieken zijn een leuke extra. |

## Mijn reactie

Ik ben het eens met de feedback van Arend.

| Punt | Wat ik ermee doe |
|---|---|
| Eerst zelf een `.env` aanmaken | Klopt. In mijn README stonden geen installatiestappen. Die heb ik toegevoegd (15-12-2026): de stappen voor Composer, `.env`, de sleutel, de database met testdata en het opstarten. |
| Formulier na de herkenning is leeg | Dit had ik zelf ook al gevonden bij het handmatig testen (zie `docs/04-testen/handmatige-tests.md`). Het komt als verbeterpunt in het verbeterdocument: titel, artiest en jaar staan dan al ingevuld, en je kunt ze nog aanpassen. Dit is een deel van F9 (Kan). |
| Sleepvak bij het uploaden | Een goede toevoeging, want zo staat het ook in mijn wireframe. Het komt als verbeterpunt in het verbeterdocument. |
| De punten die goed zijn | Fijn om te horen dat de stub helpt: daardoor kan iemand anders mijn app meteen uitproberen, zonder API-sleutel. |

De twee verbeterpunten (formulier invullen en sleepvak) bespreek ik met mijn docent bij het verbeterdocument (taak 40). Daar wordt besloten welke punten ik nog uitvoer.
