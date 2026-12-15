# Peer review gegeven – SportConnect (sportteam-management-tool)

Gemaakt door: Jona van der Wal · Voor: Arend Zaag · Repository: https://github.com/ArendZaag/sportteam-management-tool (branch `main`, laatste commit `7430d4d` van 14-12-2026)

## Hoe ik de review heb gedaan

- Ik gebruik de checklist uit "Proefexamen – templates en hulpbronnen", gebaseerd op de richtlijn van Google voor code review.
- Per onderwerp geef ik een oordeel (**goed**, **kan beter** of **ontbreekt**) met een voorbeeld: bestand en regel.
- **Werking:** de app heb ik zelf geïnstalleerd en uitgeprobeerd.
- **De code:** die heb ik samen met de AI-assistent (Claude) doorgenomen. De AI heeft de code gelezen en de punten met bestand en regel opgezocht. Ik heb ze nagelopen en bepaald wat ik als feedback geef.
- Ik begin met wat goed is. Verbeterpunten schrijf ik als tip of vraag, want misschien heb je een reden die ik niet ken.

## Checklist

| Onderwerp | Vraag | Oordeel | Voorbeeld en tip |
|---|---|---|---|
| Goed gedaan | Wat vond je sterk aan dit werk? | Goed | De rechten zijn op drie plekken goed geregeld: de middleware `HeeftRol` laat alleen de juiste rol door (`routes/api.php:16-38`), de controller controleert of het je eigen team is (`TrainerController.php:301-317`), en de Form Requests laten alleen je eigen teams toe (`TrainingPlannenRequest.php:21-24`). De validatie van een uitslag met sets is slim: elke set moet een winnaar hebben en na de beslissende set mag er geen set meer komen (`UitslagRequest.php:171-205`). Een uitslag wordt in één transactie opgeslagen (`TrainerController.php:210-236`). Er zijn 54 tests, ook voor de rechten per rol. De reden van een afmelding is optioneel, met de AVG als reden (`SpelerController.php:97-98`). |
| Werking | Doet de code wat in het ontwerp staat? Heb je het zelf uitgeprobeerd? | *Nog invullen* | *Nog invullen na het uitproberen.* |
| Ontwerp | Staat de code op een logische plek (model, controller, view)? | Goed | De statistieken staan in een aparte service die de trainers- en beheerpagina allebei gebruiken (`app/Services/Statistieken.php`). Validatie staat in Form Requests, rollen en statussen in enums. Tip: `TrainerController` is 340 regels en `overzicht()` alleen al 77 regels (`TrainerController.php:33-110`). Je zou het omzetten naar JSON (`trainingData()`, `wedstrijdData()`) in een API Resource kunnen zetten. Dan wordt de controller korter. |
| Leesbaarheid | Begrijp je de code zonder uitleg? Zijn namen duidelijk? | Goed | Duidelijke Nederlandse namen (`controleerEigenTeam`, `controleerNietGespeeld`) en goed commentaar boven de functies. Kleine tip: de rollen zijn Engels (`admin`, `trainer`, `player`, `rol:player`), terwijl de rest Nederlands is. In de frontend heten sommige componenten `headerComp.vue` en `footerComp.vue`, andere `TrainingFormulier.vue`. Eén stijl (PascalCase) leest makkelijker. |
| Eenvoud | Kan iets simpeler? Staat er dubbele code? | Kan beter | Er staat code op meerdere plekken. (1) De functie `datum()` staat drie keer: `TrainerController.php:336`, `SpelerController.php:212` en `BeheerController.php:96`. (2) Winst, gelijk of verlies uitrekenen staat in `Statistieken.php:82` en in `SpelerController.php:200`. (3) In `SpelerController.php:55` en `:181` schrijf je de `where` voor thuis- of uitwedstrijden zelf, terwijl de scope `vanTeams` daarvoor bestaat (`Wedstrijd.php:55`). (4) Het opkomstpercentage rekent `SpelerController.php:171` zelf uit, terwijl `Statistieken::percentage()` dat al doet. Tip: zet zulke dingen op één plek, dan hoef je een fout ook maar één keer op te lossen. |
| Codeconventies | Volgt de code de afspraken van de taal of het framework? | Goed | Je gebruikt de Laravel-manier: Form Requests, enums met casts, scopes, relaties en `abort_unless`. Tips: de standaardtests van Laravel staan er nog (`tests/Feature/ExampleTest.php`, `tests/Unit/ExampleTest.php`). In `CheckIfAdmin.php` staat nog het Engelse commentaar van Backpack ("VERY IMPORTANT ..."), terwijl je de controle al hebt aangepast. |
| Tests | Zijn er tests voor de belangrijkste logica? Falen ze als de code stuk is? | Goed | 54 tests, met per rol of hij wel of niet bij de gegevens kan, bijvoorbeeld `test_training_van_ander_team_wijzigen_mag_niet` en `test_uitslag_van_toekomstige_of_andermans_wedstrijd_mag_niet`. Tips: de frontend heeft geen tests. Ik zie geen test voor het opnieuw invoeren van een uitslag (zie Beveiliging, vraag 1). |
| Beveiliging | Wordt invoer gevalideerd? Kan een gebruiker bij gegevens van een ander? Staan er geheimen in de code? | Goed, met vragen | Goed: inloggen heeft een limiet van 6 pogingen per minuut (`routes/api.php:9`), de sessie wordt vernieuwd na het inloggen, Sanctum beschermt tegen CSRF, `.env` staat niet in Git en alle invoer wordt gevalideerd. Mijn vragen staan hieronder. |
| Versiebeheer | Zijn de commits klein en de commitberichten duidelijk? | Kan beter | Er zijn 6 commits, allemaal op `main`. Ze zijn erg groot: `7430d4d` verandert 52 bestanden en 5303 regels, en het bericht noemt vier dingen tegelijk. Tip: maak per onderdeel een commit en per taak een branch. Dan kun je later zien wat er per stap is veranderd. Ook staat er een tijdelijk Word-bestand in Git: `documentatie/logboek/~$gboek (ai) documentatie.docx`. Met `~$*` in `.gitignore` gebeurt dat niet meer. De `README.md` heeft maar twee regels. De installatiestappen staan alleen in `CLAUDE.md`; voor je docent zijn ze in de README handiger. |

## Vragen over de werking en beveiliging

1. **Uitslag opnieuw invoeren.** `uitslag()` controleert of de wedstrijd al gespeeld is en niet is afgelast, maar niet of er al een uitslag is (`TrainerController.php:199-236`). Ook mogen de trainers van beide teams een uitslag invoeren (`TrainerController.php:310-317`). Kan de trainer van het andere team zo de uitslag van jouw trainer overschrijven? Is dat zo bedoeld?
2. **Wedstrijd van een ander team wijzigen.** De trainer van het uitteam mag ook de wedstrijd wijzigen of afgelasten die de trainer van het thuisteam heeft gepland (`TrainerController.php:173-194`). Is dat de bedoeling?
3. **Volgorde van de controles.** Bij een uitslag of wedstrijd van een ander team wordt eerst de invoer gecontroleerd en pas daarna of het je eigen team is. Met foute invoer krijg je dan een validatiefout (422) in plaats van "geen toegang" (403). Tip: zet de controle op het eigen team in `authorize()` van de Form Request.
4. **Opkomst van een nieuwe speler.** De opkomst telt alle trainingen van het team die al geweest zijn, ook van vóór de speler in het team kwam (`Statistieken.php:23-58`, `SpelerController.php:158-173`). Een speler die later bij het team komt, krijgt dan een lager percentage. `team_speler` heeft wel een `created_at`. Wil je die gebruiken?
5. **`role` is fillable** (`User.php:19`). Nu kan alleen de beheerder gebruikers aanmaken, dus het is veilig. Komt er later een registratiepagina, let dan op dat iemand zichzelf geen beheerder kan maken.

## Samenvatting

**Sterk:** de rechten per rol, de validatie en het aantal tests. Je laat duidelijk zien dat een gebruiker alleen bij zijn eigen gegevens kan.

**Belangrijkste tips:**
- dubbele code samenvoegen;
- kleinere commits en een branch per taak;
- uitzoeken of het overschrijven van een uitslag (vraag 1) zo bedoeld is.
