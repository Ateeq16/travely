-- Travely complete development schema for MySQL/MariaDB on XAMPP.
-- Safe to import repeatedly: it creates missing objects and demo destination rows;
-- it does not drop existing tables or user data.
CREATE DATABASE IF NOT EXISTS travely CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travely;
SET NAMES utf8mb4;

-- FR-01: account credentials. Never store a plain-text password.
CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(160) NOT NULL,
  email VARCHAR(254) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS user_preferences (
  user_id BIGINT UNSIGNED PRIMARY KEY,
  home_city VARCHAR(120) NULL,
  preferred_currency CHAR(3) NOT NULL DEFAULT 'USD',
  interests_json JSON NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_preferences_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS user_profile_details (
  user_id BIGINT UNSIGNED PRIMARY KEY,
  nationality_code CHAR(2) NULL,
  travel_pace ENUM('relaxed','balanced','fast-paced') NOT NULL DEFAULT 'balanced',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_profile_details_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Shared destinations are curated/sample content until approved sources are connected.
CREATE TABLE IF NOT EXISTS destinations (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(180) NOT NULL,
  city VARCHAR(120) NOT NULL,
  country VARCHAR(120) NOT NULL,
  country_code CHAR(2) NULL,
  continent VARCHAR(40) NULL,
  category VARCHAR(60) NULL,
  description TEXT NULL,
  best_time_to_visit VARCHAR(180) NULL,
  daily_budget_min DECIMAL(12,2) NULL,
  daily_budget_max DECIMAL(12,2) NULL,
  budget_currency CHAR(3) NOT NULL DEFAULT 'USD',
  local_transport TEXT NULL,
  language VARCHAR(120) NULL,
  weather_note VARCHAR(255) NULL,
  travel_tips TEXT NULL,
  image_path VARCHAR(500) NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  content_label ENUM('sample','curated','verified') NOT NULL DEFAULT 'sample',
  source_url VARCHAR(1000) NULL,
  reviewed_at DATE NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_destinations_slug (slug),
  KEY idx_destinations_country (country),
  KEY idx_destinations_continent (continent),
  KEY idx_destinations_category (category)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS destination_attractions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  destination_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(180) NOT NULL,
  description TEXT NULL,
  category VARCHAR(80) NULL,
  estimated_cost DECIMAL(12,2) NULL,
  cost_currency CHAR(3) NULL,
  source_url VARCHAR(1000) NULL,
  reviewed_at DATE NULL,
  content_label ENUM('sample','curated','verified') NOT NULL DEFAULT 'sample',
  CONSTRAINT fk_attractions_destination FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
  KEY idx_attractions_destination (destination_id)
) ENGINE=InnoDB;

-- FR-02 / FR-05: a trip belongs to exactly one account; itinerary rows cascade with it.
CREATE TABLE IF NOT EXISTS trips (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  destination_id BIGINT UNSIGNED NULL,
  destination_city VARCHAR(120) NOT NULL,
  destination_country VARCHAR(120) NOT NULL,
  departure_date DATE NULL,
  return_date DATE NULL,
  travelers SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  budget_amount DECIMAL(12,2) NULL,
  budget_currency CHAR(3) NOT NULL DEFAULT 'USD',
  status ENUM('draft','planned','completed','cancelled') NOT NULL DEFAULT 'planned',
  itinerary_json JSON NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_trips_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_trips_destination FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL,
  KEY idx_trips_user_dates (user_id, departure_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS trip_preferences (
  trip_id BIGINT UNSIGNED PRIMARY KEY,
  origin_city VARCHAR(120) NULL,
  duration_days SMALLINT UNSIGNED NULL,
  budget_category ENUM('Budget','Standard','Premium','Luxury') NOT NULL DEFAULT 'Standard',
  travel_pace ENUM('Relaxed','Balanced','Fast-paced') NOT NULL DEFAULT 'Balanced',
  estimated_total DECIMAL(12,2) NULL,
  estimate_currency CHAR(3) NOT NULL DEFAULT 'USD',
  special_notes VARCHAR(1000) NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_trip_preferences_trip FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Supports optional multi-city trips; the current planner saves one destination per trip.
CREATE TABLE IF NOT EXISTS trip_destinations (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  trip_id BIGINT UNSIGNED NOT NULL,
  destination_id BIGINT UNSIGNED NULL,
  sequence_number SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  city VARCHAR(120) NOT NULL,
  country VARCHAR(120) NOT NULL,
  arrival_date DATE NULL,
  departure_date DATE NULL,
  UNIQUE KEY uq_trip_destination_sequence (trip_id, sequence_number),
  CONSTRAINT fk_trip_destinations_trip FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
  CONSTRAINT fk_trip_destinations_destination FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS trip_interests (
  trip_id BIGINT UNSIGNED NOT NULL,
  interest VARCHAR(60) NOT NULL,
  PRIMARY KEY (trip_id, interest),
  CONSTRAINT fk_trip_interests_trip FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS itinerary_days (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  trip_id BIGINT UNSIGNED NOT NULL,
  day_number SMALLINT UNSIGNED NOT NULL,
  trip_date DATE NULL,
  title VARCHAR(180) NULL,
  estimated_expense DECIMAL(12,2) NULL,
  expense_currency CHAR(3) NOT NULL DEFAULT 'USD',
  UNIQUE KEY uq_itinerary_trip_day (trip_id, day_number),
  CONSTRAINT fk_itinerary_days_trip FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS itinerary_activities (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  itinerary_day_id BIGINT UNSIGNED NOT NULL,
  time_of_day ENUM('morning','afternoon','evening','other') NOT NULL DEFAULT 'other',
  title VARCHAR(180) NOT NULL,
  description TEXT NULL,
  place_name VARCHAR(180) NULL,
  estimated_cost DECIMAL(12,2) NULL,
  cost_currency CHAR(3) NOT NULL DEFAULT 'USD',
  sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  CONSTRAINT fk_activities_day FOREIGN KEY (itinerary_day_id) REFERENCES itinerary_days(id) ON DELETE CASCADE,
  KEY idx_activities_day_order (itinerary_day_id, sort_order)
) ENGINE=InnoDB;

-- FR-01: traveller-entered booking reference only; Travely never books or stores payment data.
CREATE TABLE IF NOT EXISTS booking_references (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  trip_id BIGINT UNSIGNED NOT NULL,
  booking_type ENUM('flight','hotel','other') NOT NULL,
  provider_name VARCHAR(160) NOT NULL,
  reference_code VARCHAR(120) NOT NULL,
  provider_url VARCHAR(1000) NULL,
  note VARCHAR(500) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_booking_reference_trip FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
  KEY idx_booking_reference_trip (trip_id)
) ENGINE=InnoDB;

-- FR-03: sourced, dated guidance. This table must never be treated as an official decision engine.
CREATE TABLE IF NOT EXISTS visa_guidance (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nationality_code CHAR(2) NOT NULL,
  destination_code CHAR(2) NOT NULL,
  travel_purpose ENUM('tourism','business','study','transit','other') NOT NULL DEFAULT 'tourism',
  duration_max_days SMALLINT UNSIGNED NULL,
  visa_summary TEXT NOT NULL,
  passport_validity_guidance TEXT NULL,
  insurance_guidance TEXT NULL,
  embassy_name VARCHAR(220) NULL,
  embassy_contact VARCHAR(500) NULL,
  official_source_url VARCHAR(1000) NOT NULL,
  reviewed_at DATE NULL,
  content_label ENUM('sample','curated','verified') NOT NULL DEFAULT 'sample',
  KEY idx_visa_lookup (nationality_code, destination_code, travel_purpose)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS visa_checklist_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  guidance_id BIGINT UNSIGNED NOT NULL,
  item_text VARCHAR(500) NOT NULL,
  sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  CONSTRAINT fk_visa_checklist_guidance FOREIGN KEY (guidance_id) REFERENCES visa_guidance(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- FR-04: rulebook, advisories and official source history.
CREATE TABLE IF NOT EXISTS country_rules (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  country_code CHAR(2) NOT NULL,
  country_name VARCHAR(120) NOT NULL,
  category ENUM('local_laws','customs','prohibited_items','public_conduct','photography','driving','health','emergency') NOT NULL,
  title VARCHAR(220) NOT NULL,
  description TEXT NOT NULL,
  warning_level ENUM('info','caution','important') NOT NULL DEFAULT 'info',
  source_url VARCHAR(1000) NULL,
  reviewed_at DATE NULL,
  content_label ENUM('sample','curated','verified') NOT NULL DEFAULT 'sample',
  KEY idx_rules_country_category (country_code, category)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS travel_advisories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  country_code CHAR(2) NOT NULL,
  title VARCHAR(220) NOT NULL,
  summary TEXT NOT NULL,
  advisory_level VARCHAR(60) NULL,
  issuing_authority VARCHAR(180) NULL,
  source_url VARCHAR(1000) NOT NULL,
  published_at DATE NULL,
  reviewed_at DATE NULL,
  content_label ENUM('sample','curated','verified') NOT NULL DEFAULT 'sample',
  KEY idx_advisories_country_date (country_code, reviewed_at)
) ENGINE=InnoDB;

-- FR-08: never seed invented emergency numbers. Empty tables display "verify official source".
CREATE TABLE IF NOT EXISTS emergency_contacts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  country_code CHAR(2) NOT NULL,
  country_name VARCHAR(120) NOT NULL,
  city VARCHAR(120) NULL,
  contact_type ENUM('police','ambulance','fire','tourist_police','embassy','consulate','other') NOT NULL,
  organization_name VARCHAR(220) NOT NULL,
  phone VARCHAR(80) NULL,
  email VARCHAR(254) NULL,
  address TEXT NULL,
  official_url VARCHAR(1000) NULL,
  instructions TEXT NULL,
  source_url VARCHAR(1000) NOT NULL,
  reviewed_at DATE NULL,
  content_label ENUM('sample','curated','verified') NOT NULL DEFAULT 'sample',
  KEY idx_emergency_country_type (country_code, contact_type)
) ENGINE=InnoDB;

-- FR-06: controlled/demo rates are explicitly marked; no live-rate claim.
CREATE TABLE IF NOT EXISTS exchange_rates (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  base_currency CHAR(3) NOT NULL,
  quote_currency CHAR(3) NOT NULL,
  rate DECIMAL(18,8) NOT NULL,
  rate_source VARCHAR(180) NOT NULL DEFAULT 'Travely demonstration rate',
  is_demo TINYINT(1) NOT NULL DEFAULT 1,
  sampled_at DATETIME NOT NULL,
  UNIQUE KEY uq_exchange_pair_sample (base_currency, quote_currency, sampled_at)
) ENGINE=InnoDB;

-- FR-07 future provider integration. Keep only expiring result references; never store provider credentials.
CREATE TABLE IF NOT EXISTS provider_searches (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  service_type ENUM('flight','hotel') NOT NULL,
  provider_key VARCHAR(80) NOT NULL,
  search_criteria_json JSON NOT NULL,
  provider_session_ref VARCHAR(255) NULL,
  expires_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_provider_search_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  KEY idx_provider_search_expiry (expires_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS provider_clicks (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  search_id BIGINT UNSIGNED NULL,
  provider_key VARCHAR(80) NOT NULL,
  result_reference VARCHAR(255) NULL,
  clicked_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_provider_click_search FOREIGN KEY (search_id) REFERENCES provider_searches(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Optional future contact form storage. Never retain messages longer than the published policy.
CREATE TABLE IF NOT EXISTS contact_messages (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  email VARCHAR(254) NOT NULL,
  subject VARCHAR(220) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Initial destination catalogue matches the current Travely destination cards.
INSERT IGNORE INTO destinations (slug,city,country,country_code,continent,category,description,best_time_to_visit,daily_budget_min,daily_budget_max,budget_currency,language,is_featured,content_label) VALUES
('paris-france','Paris','France','FR','Europe','Culture','Sample destination profile for planning demonstrations.','April to June; September to October',100,250,'EUR','French',1,'sample'),
('dubai-uae','Dubai','United Arab Emirates','AE','Asia','Luxury','Sample destination profile for planning demonstrations.','November to March',120,320,'AED','Arabic',1,'sample'),
('istanbul-turkiye','Istanbul','Türkiye','TR','Europe','Culture','Sample destination profile for planning demonstrations.','April to May; September to November',70,180,'TRY','Turkish',1,'sample'),
('london-uk','London','United Kingdom','GB','Europe','City break','Sample destination profile for planning demonstrations.','May to September',110,280,'GBP','English',1,'sample'),
('tokyo-japan','Tokyo','Japan','JP','Asia','Culture','Sample destination profile for planning demonstrations.','March to May; October to November',90,240,'JPY','Japanese',1,'sample'),
('bangkok-thailand','Bangkok','Thailand','TH','Asia','Food','Sample destination profile for planning demonstrations.','November to February',45,140,'THB','Thai',1,'sample'),
('kuala-lumpur-malaysia','Kuala Lumpur','Malaysia','MY','Asia','City break','Sample destination profile for planning demonstrations.','May to July; December to February',50,150,'MYR','Malay',1,'sample'),
('rome-italy','Rome','Italy','IT','Europe','History','Sample destination profile for planning demonstrations.','April to June; September to October',90,230,'EUR','Italian',1,'sample');

-- Suggested table responsibilities:
-- users, user_preferences, user_profile_details: FR-01 accounts and preferences
-- trips, trip_preferences, trip_interests, itinerary_days, itinerary_activities: FR-02/FR-05
-- destinations, destination_attractions, visa_guidance, visa_checklist_items: FR-03
-- country_rules, travel_advisories: FR-04
-- exchange_rates: FR-06
-- provider_searches, provider_clicks, booking_references: FR-01/FR-07
-- emergency_contacts: FR-08
