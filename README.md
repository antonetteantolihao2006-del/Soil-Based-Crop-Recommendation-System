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
1. Extract the ZIP, rename the extracted project folder to `soil-farm-main`, and place it inside `C:\xampp\htdocs\`. Back up your existing project folder first.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database/schema.sql`, and import it. The script creates the `soil_farm_system` database and starter tables.
5. Check `config/database.php`. It is configured for host `127.0.0.1`, MySQL port `3307`, user `root`, and an empty password to match the earlier local setup. Change these if your XAMPP settings differ.
6. Import `database/upgrade.sql` after the original `database/schema.sql` so the new testing-method and research-reference tables are added without deleting existing soil records.
7. Visit `http://localhost/Soil-Based-Crop-Recommendation-System/setup-admin.php`.
8. Create the first administrator account (use a strong password).
9. Visit `http://localhost/Soil-Based-Crop-Recommendation-System/` and sign in.

## Current working foundation
- Login and logout with PHP sessions
- First-admin setup page (only available while the users table is empty)
- Admin and Farmer roles
- Dashboard with record counts and recent soil records
- Soil data entry for laboratory measurements and STK Low/Medium/High categories
- Storage of each parameter's method, unit, and sample date
- Research-source, crop/tree profile, and per-parameter criterion management
- Method- and unit-matched crop/tree suitability evaluation
- Analysis history, reports, and decision-support guidance

## Important project notes
- This is a locally hosted PHP application with a desktop-oriented layout. It currently opens in a browser. It is not yet a compiled native Windows `.exe`.
- Recommendations are generated only where an administrator has entered a matching research criterion for the same parameter, method, and unit. The ZIP intentionally contains no invented crop thresholds. Until evidence-backed criteria are entered, a plant will show “Insufficient data.”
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


## Research database and recommendation rules
- First import `database/schema.sql`, then import `database/upgrade.sql` into the same database. The upgrade preserves existing records.
- Log in as Admin and open **Admin Management**. Add the plant profile, add the research publication/official technical source, then add each supported parameter criterion.
- For numeric criteria, the method key and unit must match the farmer's soil report exactly. pH, moisture, N, P, and K can have different methods and units.
- For STK criteria, use method key `STK` and category ranges (Low=1, Medium=2, High=3). Only add these if the selected kit's published chart supports the crop-specific interpretation.
- The current result reports how many of the five parameters (pH, moisture, N, P, and K) fall within their documented ranges. A plant is marked “Insufficient data” unless all five parameters have comparable research criteria. This is a parameter comparison, not a validated yield prediction or universal suitability rating.
- A criterion is not a plant's nutrient uptake amount. Use only published soil-test interpretation or crop-response thresholds relevant to the stated crop, soil, extraction method, units, and region.
- The app does not measure soil. Farmers must enter actual laboratory/STK results. Do not estimate NPK from soil texture or soil type.
