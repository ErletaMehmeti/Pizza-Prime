# 🍕 Pizza Prime - Modern Restaurant Web App

Pizza Prime është një aplikacion i plotë web për një restorant modern (pica, burgera, deserte dhe pije). Projekti është ndërtuar me një dizajn modern, plotësisht responsiv, me animacione të bukura dhe një sistem funksional për menaxhimin e porosive dhe shportës.

## ✨ Karakteristikat Kryesore (Features)
- **Dizajn Modern & Responsiv:** Punon në mënyrë të përsosur në telefon, tablet dhe kompjuter.
- **Menu Dinamike:** Të gjitha kategoritë dhe produktet tërhiqen automatikisht nga databaza MySQL.
- **Shporta e Porosive (Cart):** Përdoruesit mund të shtojnë produkte në shportë, e cila ruhet në `localStorage`.
- **Sistem Porosish:** Shporta lidhet direkt me databazën për të ruajtur porositë në tabelat `orders` dhe `order_items`.
- **Animacione:** Efekte të bukura `fade-up` kur hapet faqja dhe hover efekte në produkte.
- **Faqe Shtesë:** Rreth Nesh, Kontakt, dhe Formular për Aplikim Pune (Apliko).

## 🛠️ Teknologjitë e Përdorura
- **Backend:** PHP (me PDO për siguri ndaj SQL Injection)
- **Frontend:** HTML5, CSS3, JavaScript (Fetch API për porositë)
- **Databaza:** MySQL
- **Dizajni:** Google Fonts (Poppins), FontAwesome (opsionale), Unsplash (për banner).

## 🚀 Si ta Instalosh Projektin (Installation)

Për ta ekzekutuar këtë projekt në kompjuterin tënd, ndiq këto hapa:

### 1. Kërkesat (Prerequisites)
- [XAMPP](https://www.apachefriends.org/) (ose WAMP/MAMP) i instaluar.
- Git (opsionale, për ta klonuar).

### 2. Hapat
1. **Shkarko projektin** (ose klonoje me `git clone`).
2. **Zhvendose projektin** në folderin e serverit tënd lokal:
   - Për XAMPP: `C:\xampp\htdocs\Pizza Prime`
3. **Ndiz XAMPP:** Hap XAMPP Control Panel dhe ndiz **Apache** dhe **MySQL**.
4. **Krijo Databazën:**
   - Hap [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
   - Krijo një databazë të re me emrin `urbanpizza_db`.
   - Shko te skeda **Import** dhe ngarko file-in `database.sql` që ndodhet në këtë repository.
5. **Konfiguro lidhjen me databazën:**
   - Hap file-in `config.php` dhe sigurohu që të dhënat përputhen me serverin tënd:
     ```php
     $host = "localhost";
     $dbname = "urbanpizza_db";
     $username = "root";
     $password = "";
