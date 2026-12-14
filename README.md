# Gestor de Tasques · Aplicació MVC en PHP

Aplicació web CRUD desenvolupada en PHP natiu amb arquitectura Model-Vista-Controlador (MVC), connexió PDO mitjançant el patró Singleton, enrutador propi amb càlcul automàtic de `basePath`, validació de dades, missatges flash i Bootstrap 5.

## Estructura del projecte
- `index.php` — Front Controller i registre de rutes.
- `Router.php` — Gestió de rutes fixes i dinàmiques i gestió d'errors 404.
- `config/Database.php` — Connexió PDO (patró Singleton).
- `models/Tasca.php` — Operacions CRUD amb sentències preparades.
- `controllers/` — `HomeController.php` i `TaskController.php`.
- `helpers/` — `Validator.php` i `FlashMessages.php`.
- `views/` — Plantilles (`layouts/`, `home/`, `tasques/`).
- `assets/css/style.css` — Estils personalitzats.
- `database.sql` — Script de creació de la base de dades `mini_mvc` i dades inicials.
- `.htaccess` — Reescriptura d'URLs per a Apache (`mod_rewrite`).

## Instal·lació ràpida
1. Importa `database.sql` al teu servidor MySQL/MariaDB.
2. Ajusta les credencials a `config/Database.php` si el teu servidor local fa servir `root` sense contrasenya (actualment configurat amb l'usuari `usuari_mvc`).
3. Assegura't que Apache té `mod_rewrite` activat i `AllowOverride All` per a la carpeta del projecte.
