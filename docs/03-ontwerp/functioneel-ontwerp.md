# Functioneel ontwerp – Vinyl Playback Tracker

Gemaakt door: Jona van der Wal · Docent: Glenn · Versie 1 · Datum: 25 november 2026

## 1. Inleiding

In dit functioneel ontwerp beschrijf ik wat de Vinyl Playback Tracker doet, gezien vanuit de gebruiker: welke schermen er zijn, welke acties een gebruiker kan uitvoeren en hoe het proces van fragment uploaden tot luistermoment verloopt. Hoe ik het technisch bouw, staat in het technisch ontwerp.

De app is bedoeld voor muziekliefhebbers die vinylplaten verzamelen en draaien. De gebruiker beheert zijn eigen collectie. Als hij een plaat draait, uploadt hij een kort geluidsfragment. De app herkent het nummer via Audd.io, zoekt de plaat in zijn collectie en slaat een luistermoment op. Met die luistermomenten laat de app statistieken zien.

## 2. Gebruikers

Er is één soort gebruiker: de **muziekliefhebber met een account**. Een beheerder is niet nodig (afspraak uit het intakegesprek).

| Gebruiker | Wat hij kan |
|---|---|
| Bezoeker (niet ingelogd) | Een account aanmaken en inloggen |
| Gebruiker (ingelogd) | Zijn eigen collectie beheren, fragmenten uploaden, zijn eigen luistermomenten en statistieken bekijken |

Een gebruiker ziet **alleen zijn eigen gegevens**. Platen, luistermomenten en statistieken van andere gebruikers zijn nooit zichtbaar.

## 3. Use case diagram

Het use case diagram laat zien welke acties de gebruiker in de app kan uitvoeren. Audd.io is een externe API die het nummer herkent als de gebruiker een fragment uploadt.

![Use case diagram](diagrammen/use-case-diagram.svg)

### Use cases in het kort

| Nr | Use case | Beschrijving |
|---|---|---|
| UC1 | Account aanmaken | De bezoeker vult naam, e-mailadres en wachtwoord (twee keer) in. Het e-mailadres moet uniek zijn. Daarna is hij ingelogd. |
| UC2 | Inloggen / uitloggen | De gebruiker logt in met e-mailadres en wachtwoord. Bij een fout ziet hij "Deze gegevens kloppen niet". |
| UC3 | Collectie bekijken | De gebruiker ziet een lijst met al zijn platen en kan zoeken op titel of artiest. |
| UC4 | Plaat toevoegen | De gebruiker vult titel en artiest (verplicht) en eventueel releasejaar, genre en conditie in. |
| UC5 | Plaat bewerken | De gebruiker past de gegevens van een eigen plaat aan. |
| UC6 | Plaat verwijderen | De gebruiker verwijdert een eigen plaat na een bevestiging. De luistermomenten van die plaat worden ook verwijderd. |
| UC7 | Fragment uploaden | De gebruiker uploadt een geluidsfragment. De app laat het herkennen (UC8) en slaat een luistermoment op. |
| UC8 | Nummer herkennen | De app stuurt het fragment naar Audd.io en verwerkt het antwoord. Dit gebeurt altijd als onderdeel van UC7 («include»). |
| UC9 | Statistieken bekijken | De gebruiker ziet zijn meest gedraaide platen en zijn favoriete artiesten. |

## 4. Schermen (wireframes)

De wireframes laten zien wat er op elk scherm staat. Ze zijn bewust simpel: het gaat om de inhoud en de knoppen, niet om kleuren of opmaak. Bovenaan elk scherm (na het inloggen) staat een menu met **Mijn collectie**, **Fragment uploaden**, **Statistieken** en **Uitloggen**.

### 4.1 Inloggen en account aanmaken

![Inloggen en registreren](wireframes/01-inloggen-registreren.svg)

- Links logt een bestaande gebruiker in, rechts maakt een nieuwe gebruiker een account aan.
- Na het inloggen of registreren komt de gebruiker op **Mijn collectie**.

### 4.2 Mijn collectie

![Mijn collectie](wireframes/02-mijn-collectie.svg)

- Een tabel met alle platen van de gebruiker: titel, artiest, jaar, genre en conditie.
- Zoeken op titel of artiest.
- Per plaat de acties **Bewerken** en **Verwijderen** (met een bevestiging: "Weet je het zeker?").
- Met **+ Plaat toevoegen** gaat de gebruiker naar het formulier.
- Heeft de gebruiker nog geen platen, dan staat er: "Je collectie is nog leeg. Voeg je eerste plaat toe."

### 4.3 Plaat toevoegen of bewerken

![Plaat toevoegen](wireframes/03-plaat-toevoegen.svg)

| Veld | Verplicht | Regels |
|---|---|---|
| Titel | Ja | Maximaal 255 tekens |
| Artiest | Ja | Maximaal 255 tekens |
| Releasejaar | Nee | Een jaar tussen 1900 en het huidige jaar |
| Genre | Nee | Maximaal 100 tekens |
| Conditie | Nee | Keuze uit: Nieuw, Zeer goed, Goed, Redelijk, Slecht |

Klopt een veld niet, dan ziet de gebruiker een melding direct onder dat veld, bijvoorbeeld "Titel is verplicht". Wat hij al had ingevuld, blijft staan.

### 4.4 Fragment uploaden

![Fragment uploaden](wireframes/04-fragment-uploaden.svg)

- De gebruiker kiest een geluidsfragment of sleept het in het vak.
- Toegestaan: **mp3, wav of m4a**, maximaal **10 MB**.
- Met **Herkennen** stuurt de app het fragment naar Audd.io.

### 4.5 Resultaat van de herkenning

![Resultaat](wireframes/05-resultaat.svg)

Na het uploaden ziet de gebruiker één van deze meldingen:

| Situatie | Melding | Wat er gebeurt |
|---|---|---|
| Nummer herkend, plaat staat in de collectie | "Herkend en opgeslagen: Billie Jean – Michael Jackson" | Het luistermoment is opgeslagen bij de plaat |
| Nummer herkend, meerdere platen passen | "Bij welke plaat hoort dit nummer?" + keuzelijst | De gebruiker kiest de plaat, daarna wordt het luistermoment opgeslagen |
| Nummer herkend, plaat staat niet in de collectie | "Deze plaat staat nog niet in je collectie" | De gebruiker kan de plaat toevoegen; titel en artiest zijn al ingevuld. Daarna wordt het luistermoment opgeslagen |
| Geen nummer herkend | "Geen nummer herkend. Probeer een langer fragment of neem dichter bij de speaker op." | Er wordt niets opgeslagen |
| Ongeldig bestand | "Dit bestand kan niet worden gebruikt. Kies een mp3, wav of m4a van maximaal 10 MB." | Het fragment wordt niet verstuurd |
| Audd.io niet bereikbaar of geeft een fout | "De herkenning is nu niet beschikbaar. Probeer het later opnieuw." | Er wordt niets opgeslagen |

### 4.6 Statistieken

![Statistieken](wireframes/06-statistieken.svg)

Ik toon twee statistieken (de keuze was vrij, afspraak uit het intakegesprek):

1. **Meest gedraaide platen**: de top 5 platen met het aantal luistermomenten, als staafjes. Naast de titel staat de artiest.
2. **Favoriete artiesten**: de top 5 artiesten die de gebruiker het vaakst draait, met het aantal keer. Heeft hij meer platen van dezelfde artiest, dan tellen die samen.

Staan er twee gelijk, dan staan ze op alfabet.

Heeft de gebruiker nog geen luistermomenten, dan staat er: "Nog geen luistermomenten. Upload een fragment om te beginnen."

De hele app is in het Nederlands, ook de meldingen en de foutpagina's.

## 5. Proces: van fragment tot luistermoment

Het activiteitendiagram laat zien wat er gebeurt als de gebruiker een fragment uploadt, inclusief alle situaties waarin het niet lukt.

```mermaid
flowchart TD
    start([Start]) --> upload[Gebruiker kiest een fragment<br/>en klikt op Herkennen]
    upload --> geldig{Bestand geldig?<br/>mp3, wav of m4a, max. 10 MB}
    geldig -- nee --> fout1[Melding: ongeldig bestand]
    fout1 --> eind1([Einde])
    geldig -- ja --> audd[App stuurt fragment naar Audd.io]
    audd --> verwijder[App verwijdert het fragment]
    verwijder --> bereik{Audd.io bereikbaar en<br/>geen foutmelding?}
    bereik -- nee --> fout2[Melding: herkenning niet beschikbaar]
    fout2 --> eind2([Einde])
    bereik -- ja --> match{Nummer herkend?}
    match -- nee --> fout3[Melding: geen nummer herkend]
    fout3 --> eind3([Einde])
    match -- ja --> zoek[App zoekt platen in de collectie<br/>met dezelfde artiest en album]
    zoek --> aantal{Hoeveel platen passen?}
    aantal -- precies één --> opslaan[Luistermoment opslaan]
    aantal -- meerdere --> kies[Gebruiker kiest de juiste plaat]
    kies --> opslaan
    aantal -- geen --> toevoegen{Plaat toevoegen?}
    toevoegen -- ja --> nieuw[Gebruiker vult de plaat aan en slaat op<br/>titel en artiest staan al ingevuld]
    nieuw --> opslaan
    toevoegen -- nee --> eind4([Einde, niets opgeslagen])
    opslaan --> klaar[Melding: herkend en opgeslagen]
    klaar --> eind5([Einde])
```

Het fragment wordt direct na het versturen naar Audd.io verwijderd, ook als de herkenning mislukt. Zo bewaar ik geen muziek van anderen (zie het hoofdstuk Privacy en beveiliging in het technisch ontwerp).

## 6. Wat niet in deze versie zit

- Een beheerderspaneel (niet nodig, afspraak uit het intakegesprek).

## 7. Alleen als er tijd over is

Na de herplanning (week 4 ziek) hebben deze onderdelen prioriteit **Kan**. Ik bouw ze alleen als er tijd over is:

- Geluid direct opnemen met de microfoon in de browser (F12).
- Een derde statistiek, zoals luistergedrag per maand (F11).
- De plaat toevoegen vanuit het resultaatscherm, met titel en artiest al ingevuld (F9). Zonder dit onderdeel ziet de gebruiker de melding "Deze plaat staat nog niet in je collectie" en voegt hij de plaat zelf toe via Mijn collectie.
- Een overzicht van de luistergeschiedenis (F10).
