# Travely — Smart International Travel Planner and Assistance System

Travely is a responsive PHP travel-planning prototype. Its frontend uses HTML, CSS, vanilla JavaScript and reusable PHP includes. FR-01 account/profile/saved-trip flows now use PHP sessions and MySQL via PDO. Search inventory, visa/rule content, exchange rates and emergency contacts remain sample or future integrations; no live booking service is connected.

## XAMPP setup

1. Put this folder under `C:\xampp\htdocs`. To use the requested URL, name the folder `travely`; otherwise use its actual folder name in the URL.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/), choose **Import**, select `database/travely.sql`, then click **Go**. The script creates the `travely` database and its tables without dropping existing rows.
4. The XAMPP defaults in `includes/config.php` are host `127.0.0.1`, database `travely`, user `root`, blank password. Update them if your local MySQL setup uses different credentials.
5. Open [http://localhost/travely/](http://localhost/travely/) if the folder is named `travely`, or `http://localhost/Final_year_project/` for the current workspace name.

For the detailed table map, relationships, data boundaries and import notes, see [`database/README.md`](database/README.md).

## Pages

- Home, Flights, Hotels, Explore Destinations, Destination Details
- Trip Planner, Visa & Travel Requirements, Country Rulebook, Currency Converter
- Emergency Assistance, My Trips, Login, Register, User Profile
- About Us, Contact Us

## Implemented interactions

- Responsive sticky navigation, mobile menu and page navigation.
- Homepage search tabs, input validation, date checks and route swapping.
- Destination search and country, continent and category filters.
- Hotel inventory through Nuitee Connect: date-based room rates, hotel content/details, rate filters, prebook price confirmation, and sandbox booking simulation.
- Six-step itinerary generator with sample estimates, print, edit and save.
- Authenticated trip saving, viewing, editing and deletion using MySQL; guest planner saves remain local to that browser.
- Account registration with password hashing, login/logout with session rotation, CSRF checks, profile/preferences updates, and owner-scoped My Trips.
- Save and display user-entered flight/hotel booking reference codes against an owned trip.
- Static demonstration currency conversion and swap action.

## Limitations and future integration

- Hotel rates depend on the selected stay dates, guest count, currency and nationality. Nuitee Prebook rechecks the final rate and availability before confirmation.
- Hotel API credentials are loaded from `includes/nuitee-secret.local.php`, which is excluded from version control. Replace the local sandbox key there if it has been rotated. The current booking button is deliberately sandbox-only and uses Nuitee's simulated payment method; production bookings require a production API key and a configured payment flow.
- Nuitee's core Rates → Prebook → Book flow is free under its Terms of Service and 5000:1 search-to-book ratio; some location and pricing-index endpoints have separate charges. See Nuitee's current [pricing page](https://docs.nuitee.com/reference/api-pricing-usage-costs).
- Visa and country-rule content is informational demonstration content. Always verify current requirements with official government and embassy sources.
- Password reset/email verification, account deletion UX, staff content administration and production hardening remain future work.
- Live provider integration requires approved partner accounts, server-side API credentials, provider-specific attribution/redirect behavior and a current retention/privacy policy. Never put provider secrets in JavaScript or browser-visible PHP.
- Booking references are stored in the local development database. Do not save payment-card, passport or password details there; production should add encryption at rest and retention controls.
- Destination photography and fonts load remotely and need an internet connection.

## Structure

```text
travely/
├── index.php, flights.php, hotels.php, destinations.php
├── destination-details.php, trip-planner.php, trip-details.php, visa-requirements.php
├── country-rulebook.php, currency-converter.php, emergency-assistance.php
├── my-trips.php, login.php, register.php, profile.php, logout.php
├── save-booking-reference.php, delete-trip.php
├── api/                         Account-owned trip read/save endpoints
├── includes/                    PHP config, PDO, shared header and footer
├── assets/css/                  Global, component and responsive styles
├── assets/js/                   Page interactions and planner behavior
└── database/                    Importable schema and database plan
```
