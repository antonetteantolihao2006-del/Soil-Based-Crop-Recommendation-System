# Soil-Based Crop Recommendation and Farm Decision Support System

This repository is the **main branch foundation** for the project. It provides the shared application shell, authentication foundation, dashboard, initial soil-data storage, navigation, and database schema. Detailed analysis and recommendation logic are intentionally left for feature branches.

## Technology
- HTML for page structure
- CSS for desktop-oriented interface styling
- JavaScript for browser-side interactions
- PHP for server-side processing
- MySQL for data storage
- XAMPP for local development

## Requirements
- XAMPP (Apache and MySQL)
- PHP 8.0+ recommended
- MySQL / MariaDB
- A modern browser

## Run locally with XAMPP
1. Copy the `soil-farm-main` folder into `C:\xampp\htdocs\`.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database/schema.sql`, and import it. The script creates the `soil_farm_system` database and starter tables.
5. Check `config/database.php`. The default XAMPP settings are host `localhost`, user `root`, and an empty password. Change them if your MySQL setup differs.
6. Visit `http://localhost/soil-farm-main/setup-admin.php`.
7. Create the first administrator account (use a strong password).
8. Visit `http://localhost/soil-farm-main/` and sign in.

## Current working foundation
- Login and logout with PHP sessions
- First-admin setup page (only available while the users table is empty)
- Admin and Farmer roles
- Dashboard with record counts and recent soil records
- Soil data form storing soil type, pH, moisture, N, P, and K
- Analysis history
- Reports summary placeholder
- Crop/tree recommendation, analysis, decision-support, and admin-management placeholders

## Important project notes
- This is a locally hosted PHP application with a desktop-oriented layout. It currently opens in a browser. It is not yet a compiled native Windows `.exe`.
- The soil input page stores values; it does **not** yet calculate suitability or generate recommendations.
- Decide and document the units and accepted ranges for nitrogen, phosphorus, and potassium before implementing the algorithm. Different soil-test methods may report different units.
- The suitability score and classification thresholds must be agreed on by the project team and supported by your chosen methodology. Do not treat placeholder thresholds as scientifically validated.
- Change the default database credentials for your environment. Do not commit real passwords or secrets to GitHub.
- For a real deployment, add CSRF protection, password reset/account-management workflows, stricter authorization, validation, and secure server configuration.

## Suggested Git branches
- `main` — integrated stable foundation
- `feature/soil-analysis`
- `feature/crop-recommendation`
- `feature/decision-support`
- `feature/reporting`
- `feature/history`
- `feature/admin-management`
- `feature/database`

Develop a feature on its own branch, test it, then open a Pull Request to merge it into `main`.
