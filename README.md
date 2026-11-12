# Travely – Smart International Travel Planner and Assistance System

Travely is a responsive PHP frontend prototype with original Travely branding and a polished travel booking inspired visual direction. It uses PHP includes, HTML, CSS, vanilla JavaScript and a starter MySQL schema. It has no build step and does not connect to live travel services.

## XAMPP setup

1. Copy this project folder to `C:\xampp\htdocs\travely` (or rename the folder to `travely`).
2. Start **Apache** in the XAMPP Control Panel. MySQL is not needed for the current frontend prototype.
3. Visit [http://localhost/travely/](http://localhost/travely/).
4. To inspect the starter schema later, import `database/travely.sql` in phpMyAdmin. The current UI does not connect to it.

The workspace folder can have any name during development. `localhost/travely` specifically requires the folder under `htdocs` to be named `travely`.

## Pages

- Home, Flights, Hotels, Explore Destinations, Destination Details
- Trip Planner, Visa & Travel Requirements, Country Rulebook, Currency Converter
- Emergency Assistance, My Trips, Login, Register, User Profile
- About Us, Contact Us

## Frontend interactions

- Responsive sticky navigation and mobile menu; currency display preference.
- Homepage search tabs for flights, stays, experiences and trip planning.
- Native form validation, date checks, flight route swapping and sample result messaging.
- Destination search and country, continent and category filters.
- Hotel price, rating, property type filters and sorting.
- Six-step itinerary builder with destination, date, budget, interests and pace inputs.
- Generated sample itinerary with cost estimates, print action, edit flow and localStorage saving.
- My Trips dashboard with view, edit and delete actions for local demo itineraries.
- Static sample-rate currency conversion and swap action.
- Demo login and registration validation; passwords are never stored.
- Browser-local travel profile preferences, contact form feedback, and rule/guidance filters.

## Limitations / future integration

- Flight, hotel, attraction, budget, currency, emergency and destination information is illustrative. No live inventory, booking, exchange-rate feed or emergency dispatch is connected.
- Visa and country-rule content is general demonstration content and must not be treated as official guidance. Confirm requirements with official government and embassy sources.
- Authentication is a client-side demonstration. For real accounts, implement server-side PHP password hashing, sessions, CSRF protection, validation, and secure MySQL persistence.
- Saved itineraries and profile preferences are stored only in the current browser's localStorage.
- Destination photography and fonts load from Unsplash and Google Fonts, so those remote assets need an internet connection. Layout and copy remain usable offline.

## Structure

```text
travely/
├── index.php
├── flights.php, hotels.php, destinations.php, destination-details.php
├── trip-planner.php, visa-requirements.php, country-rulebook.php
├── currency-converter.php, emergency-assistance.php, my-trips.php
├── login.php, register.php, profile.php, about.php, contact.php
├── includes/                 Shared PHP config, header/navigation and footer
├── assets/css/               Global, component and responsive styles
├── assets/js/                Page interactions and demo data behavior
└── database/travely.sql      Future MySQL schema starter
```
