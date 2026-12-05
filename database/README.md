# Travely database plan

The schema is in `travely.sql`. It targets MySQL/MariaDB on XAMPP, uses InnoDB foreign keys and `utf8mb4`, preserves existing records on re-import, and seeds only the eight sample destinations shown in the frontend.

## Import with XAMPP

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin/`.
3. Choose **Import**, select `database/travely.sql`, then select **Go**. The script creates and selects the `travely` database.
4. Confirm that the tables below appear under `travely`.
5. Open `includes/config.php`. The local defaults are database `travely`, host `127.0.0.1`, user `root`, blank password. Change those only if your local MySQL credentials differ. Deployed credentials should come from environment variables, not public source control.
6. Open the project through Apache, for example `http://localhost/Final_year_project/`. If you rename the folder to `travely`, use `http://localhost/travely/`.

Import the SQL into a local development database with no valuable production records. The `CREATE TABLE IF NOT EXISTS` statements do not erase existing data; if an older copy of the starter schema was already imported, the original `users`, `trips`, and `user_preferences` tables remain in place and the new supporting tables are added.

## Table map

| Area | Tables | Purpose |
| --- | --- | --- |
| FR-01 accounts | `users`, `user_preferences`, `user_profile_details` | Password hashes, account identity, nationality, home city, currency, interests, travel pace |
| FR-01 saved trips | `trips`, `trip_preferences`, `trip_destinations`, `trip_interests`, `itinerary_days`, `itinerary_activities`, `booking_references` | Account-owned trips, optional multi-city stops, saved plan, estimated itinerary, and user-entered external booking references |
| FR-02 / FR-05 planning | `destinations`, `destination_attractions`, trip and itinerary tables | Destination catalogue and saved day-by-day plans |
| FR-03 visa guidance | `visa_guidance`, `visa_checklist_items` | Nationality/destination/purpose guidance, checklist, official sources and review dates |
| FR-04 rules/advisories | `country_rules`, `travel_advisories` | Searchable country topics and sourced advisory records |
| FR-06 budget/currency | `exchange_rates` | Controlled demonstration rates or future source-labelled rates |
| FR-07 flights/hotels | `provider_searches`, `provider_clicks` | Expiring provider search references and minimal outbound-click metrics; no API secrets |
| FR-08 assistance | `emergency_contacts` | Reviewed emergency/consular contacts; intentionally no invented contacts are seeded |
| Supporting contact form | `contact_messages` | Reserved for a future server-backed contact form and retention policy |

## Main ownership relationships

```text
users ──< trips ──< trip_preferences
  │          ├──< trip_destinations >── destinations
  │          ├──< trip_interests
  │          ├──< itinerary_days ──< itinerary_activities
  │          └──< booking_references
  ├── user_preferences
  ├── user_profile_details
  └──< provider_searches ──< provider_clicks

destinations ──< destination_attractions
trips.destination_id ──> destinations.id (optional)
visa_guidance ──< visa_checklist_items
```

The PHP pages use prepared PDO statements. Every saved-trip query is scoped by the authenticated session's `user_id`; child itinerary and booking-reference rows are reached only through an owned trip. Deleting an account cascades its private profile and trips. Deleting a trip cascades its itinerary and booking references.

## Data and integration boundaries

- User passwords are stored using PHP `password_hash()` and checked with `password_verify()`; never enter a plain-text password in SQL.
- The current XAMPP integration is for local development. Use a dedicated least-privilege MySQL user for deployment rather than the local `root` account.
- The eight destination rows are explicitly labelled `sample`. Visa guidance, laws, advisories, emergency contacts, live exchange rates, and supplier inventory are not fabricated or seeded as verified records.
- Flight/accommodation API keys belong in server environment configuration, never in SQL seed rows, PHP delivered to the browser, or JavaScript.
- Provider search criteria/results must follow partner retention rules and be purged after `expires_at`. Only result references are retained for click tracking; do not store the supplier's full result feed without permission.
- Booking references are user-entered identifiers. Do not put passport details, payment card numbers, passwords, or full passenger profiles in the booking-reference fields. Production should add encryption at rest and a published retention/deletion policy.
- No table records an in-app payment or direct booking: travellers continue to the airline, agent, hotel or other provider.

## FR-01 implemented in PHP

- `register.php`: validates input, rejects duplicate emails, hashes the password and creates the account/profile rows in a transaction.
- `login.php` / `logout.php`: verifies the password hash, rotates the PHP session ID at login, and destroys the session at logout.
- `profile.php`: updates only the logged-in user's account, preferences and travel profile.
- `my-trips.php`: lists only the logged-in user's trips and booking references; includes owner-scoped delete and reference-save actions.
- `api/save-trip.php` and `api/get-trip.php`: save/read planner itineraries only for the session owner and validate CSRF tokens.

Password reset, email verification, role-based staff content editing, live external APIs, and production encryption/key management remain future work.
