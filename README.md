# Jamin – Backend Opdracht 4

Dit project is gemaakt voor Backend Opdracht 4 binnen de opleiding Software Development.  
De applicatie is gebouwd met Laravel en maakt gebruik van een MySQL database.

De applicatie toont een overzicht van producten met hun allergenen en bijbehorende leveranciersinformatie.

---

# Functionaliteit

De applicatie bevat de volgende onderdelen:

- Overzicht van producten met allergenen
- Filteren op een specifiek allergeen
- Producten worden alfabetisch gesorteerd (A-Z)
- Pagination (maximaal 4 resultaten per pagina)
- Detailpagina met leveranciergegevens
- Melding wanneer er geen adresgegevens bekend zijn

Wanneer een leverancier geen contactgegevens heeft verschijnt de melding:

> "Er is zijn geen adresgegevens bekent"

De database is opgezet via migrations en gevuld met seeders.

---

# Gebruikte technieken

- Laravel
- MySQL
- Eloquent ORM
- Blade templating
- Migrations
- Seeders
- Foreign key relaties

---

# Project installeren en starten

Volg onderstaande stappen om het project lokaal te draaien na het clonen van de repository.

---

## 1. Repository clonen

Clone het project via Git:
    git clone <jouw-github-link>
    
Ga daarna naar de projectmap:

cd jaminopdracht4

---

## 2. Dependencies installeren

Installeer alle benodigde packages:

composer install

---

## 3. .env bestand aanmaken

Kopieer het voorbeeldbestand:

Windows:
copy .env.example .env

Mac/Linux:
cp .env.example .env

---

## 4. Applicatiesleutel genereren

Genereer de Laravel APP key:

php artisan key:generate

---

## 5. Database aanmaken

Maak in phpMyAdmin een nieuwe database aan met de naam:

jamin_opdracht4

Open daarna het `.env` bestand en controleer of de databasegegevens correct zijn:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jamin_opdracht4
DB_USERNAME=root
DB_PASSWORD=

Zorg ook dat deze instellingen zo staan om database fouten te voorkomen:

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync


---

## 6. Database tabellen aanmaken en vullen

Voer migrations en seeders uit:

php artisan migrate:fresh --seed


Dit doet het volgende:
- Verwijdert bestaande tabellen
- Maakt alle tabellen opnieuw aan
- Vult de database met testdata

---

## 7. Server starten

Start de Laravel development server:

php artisan serve


Open daarna in je browser:

http://127.0.0.1:8000


---

# Testscenario

1. Ga naar "Overzicht Allergenen"
2. Bekijk de producten (maximaal 4 per pagina)
3. Controleer dat de producten alfabetisch gesorteerd zijn
4. Selecteer een allergeen in de dropdown en filter
5. Klik op het info-icoon (?) bij een product
6. Bekijk de leveranciergegevens
7. Test product "Drop ninja’s" om de melding zonder adresgegevens te zien

---

# Database structuur

De volgende tabellen worden gebruikt:

- contact
- leverancier
- product
- magazijn
- allergeen
- product_per_allergeen
- product_per_leverancier

Elke tabel bevat de verplichte systeemvelden:

- IsActief
- Opmerking
- DatumAangemaakt
- DatumGewijzigd

Relaties zijn gelegd via foreign keys.

---

# Auteur

Naam: Samir  
Opleiding: Software Development  
Opdracht: Backend Opdracht 4  
Schooljaar: 2026