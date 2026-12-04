-- site/0001_baseline.sql — the Ibes Car Rental tables as the old site (Laravel) defined them, written out from
-- its migrations (structure only, no data). Tables are ordered so the foreign keys resolve on an empty database.
-- analytics_daily_metrics (a cache the old admin kept), the Laravel admin tables and Laravel's own tables
-- (users, cache, jobs, migrations…) are left out: this site does not use them, and they stay where they are.
--
-- Quirks kept as they are (fix them in later, additive migrations if ever needed):
--   * prices are FLOAT; taxi_requests has no email column (the email address is only in the email sent)
--   * vehicles.year, vehicles.taxi, vehicles.base_price_XCD and vehicles.times_requested are not used by the site
--
-- On the live server these tables already exist, so this file must NOT be run there. Check them with
-- php app/bin/check-schema.php, then record the file as applied:
--   php core/bin/migrate.php --mark-applied=site/0001_baseline.sql

CREATE TABLE `vehicles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  `type` varchar(20) NOT NULL,
  `slug` varchar(99) NOT NULL,
  `showing` tinyint(1) NOT NULL DEFAULT 1,
  `landing_order` int(11) DEFAULT NULL,
  `base_price_XCD` double NOT NULL,
  `base_price_USD` double NOT NULL,
  `insurance` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `times_requested` int(11) NOT NULL DEFAULT 0,
  `people` tinyint(3) unsigned NOT NULL DEFAULT 4,
  `bags` int(11) DEFAULT NULL,
  `doors` tinyint(3) unsigned NOT NULL DEFAULT 4,
  `4wd` tinyint(1) NOT NULL DEFAULT 0,
  `ac` tinyint(1) NOT NULL DEFAULT 1,
  `manual` tinyint(1) NOT NULL DEFAULT 1,
  `year` int(11) NOT NULL DEFAULT 2005,
  `taxi` tinyint(1) DEFAULT 0,
  `image_filename` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `vehicle_discounts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(10) unsigned NOT NULL,
  `price_XCD` double(8,2) NOT NULL,
  `price_USD` double(8,2) NOT NULL,
  `days` tinyint(3) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `vehicle_discounts_vehicle_id_index` (`vehicle_id`),
  CONSTRAINT `vehicle_discounts_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `add_ons` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `description` mediumtext NOT NULL,
  `abbr` varchar(100) NOT NULL,
  `fixed_price` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `contact_info` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `driver_license` varchar(50) DEFAULT NULL,
  `hotel` varchar(50) DEFAULT NULL,
  `country_or_region` varchar(50) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `town_or_city` varchar(50) DEFAULT NULL,
  `state_or_county` varchar(50) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_requests` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `pick_up` datetime NOT NULL,
  `drop_off` datetime NOT NULL,
  `pick_up_location` varchar(50) NOT NULL,
  `drop_off_location` varchar(50) NOT NULL,
  `confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `contact_info_id` int(10) unsigned NOT NULL,
  `sub_total` decimal(10,2) NOT NULL,
  `car_id` int(10) unsigned NOT NULL,
  `days` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `order_requests_car_id_index` (`car_id`),
  KEY `order_requests_contact_info_id_index` (`contact_info_id`),
  CONSTRAINT `order_requests_contact_info_id_foreign` FOREIGN KEY (`contact_info_id`) REFERENCES `contact_info` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_requests_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_request_add_ons` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_request_id` int(10) unsigned NOT NULL,
  `add_on_id` int(10) unsigned NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `order_request_add_ons_order_request_id_index` (`order_request_id`),
  KEY `order_request_add_ons_add_on_id_index` (`add_on_id`),
  CONSTRAINT `order_request_add_ons_order_request_id_foreign` FOREIGN KEY (`order_request_id`) REFERENCES `order_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_request_add_ons_add_on_id_foreign` FOREIGN KEY (`add_on_id`) REFERENCES `add_ons` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `taxi_requests` (
  `request_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `pickup_location` varchar(255) NOT NULL,
  `dropoff_location` varchar(255) NOT NULL,
  `pickup_time` datetime NOT NULL,
  `number_of_passengers` int(11) NOT NULL,
  `special_requirements` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`request_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `visitor_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `visitor_id` varchar(36) NOT NULL,
  `session_id` varchar(36) NOT NULL,
  `first_seen_at` datetime NOT NULL,
  `last_seen_at` datetime NOT NULL,
  `entry_path` varchar(255) DEFAULT NULL,
  `entry_referrer` varchar(1024) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `device_type` varchar(16) NOT NULL DEFAULT 'other',
  `is_bot` tinyint(1) NOT NULL DEFAULT 0,
  `os_name` varchar(64) DEFAULT NULL,
  `browser_name` varchar(64) DEFAULT NULL,
  `language` varchar(16) DEFAULT NULL,
  `timezone` varchar(64) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `visitor_sessions_session_id_unique` (`session_id`),
  KEY `visitor_sessions_visitor_id_last_seen_at_index` (`visitor_id`,`last_seen_at`),
  KEY `visitor_sessions_device_type_last_seen_at_index` (`device_type`,`last_seen_at`),
  KEY `visitor_sessions_last_seen_at_index` (`last_seen_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `visitor_page_views` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `visitor_session_id` bigint(20) unsigned DEFAULT NULL,
  `visitor_id` varchar(36) NOT NULL,
  `visited_at` datetime NOT NULL,
  `route_path` varchar(191) NOT NULL,
  `full_url` text DEFAULT NULL,
  `query_string` text DEFAULT NULL,
  `referrer` text DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `device_type` varchar(16) NOT NULL DEFAULT 'other',
  `is_bot` tinyint(1) NOT NULL DEFAULT 0,
  `os_name` varchar(64) DEFAULT NULL,
  `browser_name` varchar(64) DEFAULT NULL,
  `language` varchar(16) DEFAULT NULL,
  `timezone` varchar(64) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `viewport_width` smallint(5) unsigned DEFAULT NULL,
  `viewport_height` smallint(5) unsigned DEFAULT NULL,
  `screen_width` smallint(5) unsigned DEFAULT NULL,
  `screen_height` smallint(5) unsigned DEFAULT NULL,
  `event_type` varchar(32) NOT NULL DEFAULT 'page_view',
  `metadata` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `visitor_page_views_visitor_session_id_foreign` (`visitor_session_id`),
  KEY `visitor_page_views_route_path_visited_at_index` (`route_path`,`visited_at`),
  KEY `visitor_page_views_visitor_id_visited_at_index` (`visitor_id`,`visited_at`),
  KEY `visitor_page_views_device_type_visited_at_index` (`device_type`,`visited_at`),
  KEY `visitor_page_views_visited_at_index` (`visited_at`),
  CONSTRAINT `visitor_page_views_visitor_session_id_foreign` FOREIGN KEY (`visitor_session_id`) REFERENCES `visitor_sessions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
