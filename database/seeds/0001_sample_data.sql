-- database/seeds/0001_sample_data.sql — LOCAL DEVELOPMENT SAMPLE DATA ONLY. Never run in production.
-- Load after migrations on an empty local database:
--   mysql -u USER -p DB_NAME < database/seeds/0001_sample_data.sql
-- The fleet as the live site published it on 2026-12-04 (its public vehicles list). No customer data.
-- Photos: php app/bin/import-vehicle-photos.php (downloads them from the live site's /gallery/).

INSERT INTO vehicles (`id`, `name`, `type`, `slug`, `showing`, `landing_order`, `base_price_XCD`, `base_price_USD`, `insurance`, `times_requested`, `people`, `bags`, `doors`, `4wd`, `ac`, `manual`, `year`, `taxi`, `image_filename`, `image`) VALUES
    (1, 'Honda CR-V', 'suv', 'honda_cr-v-2', 1, 6, 185, 70, 15, 0, 5, 3, 5, 1, 1, 0, 2012, 0, NULL, 'honda_cr-v-2.avif'),
    (2, 'Toyota Corolla Axio', 'sedan', 'toyota_corolla_axio_1', 0, NULL, 135, 50, 10, 0, 5, 2, 5, 0, 1, 0, 2013, 0, NULL, 'toyota_corolla_axio_1.avif'),
    (3, 'Honda CR-V', 'suv', 'honda_cr-v', 0, NULL, 175, 65, 15, 0, 5, 3, 5, 1, 1, 0, 2008, 0, NULL, 'honda_cr-v.avif'),
    (4, 'Toyota Corolla Axio', 'sedan', 'toyota_corolla_axio_2', 1, 2, 135, 50, 10, 0, 5, 2, 5, 0, 1, 0, 2015, 0, NULL, 'toyota_corolla_axio_2.avif'),
    (5, 'Toyota Noah', 'van', 'toyota_noah', 0, NULL, 215, 80, 20, 0, 8, 6, 5, 0, 1, 0, 2012, 0, NULL, 'toyota_noah.avif'),
    (6, 'Nissan Frontier', 'pickup', 'nissan_frontier', 0, NULL, 305, 115, 15, 0, 5, 6, 5, 1, 1, 0, 2023, 0, NULL, 'nissan_frontier.avif'),
    (9, 'Toyota Rav4 Sport', 'suv', 'toyota_rav4_sport', 1, 4, 175, 65, 15, 0, 4, NULL, 5, 0, 1, 1, 2012, 0, NULL, 'toyota_rav4_sport.avif'),
    (10, 'Toyota Vitz', 'compact', 'toyota_vitz', 1, 1, 135, 45, 10, 0, 4, 2, 4, 0, 1, 1, 2015, 0, NULL, 'toyota_vitz.avif'),
    (11, 'Toyota Raize', 'suv', 'toyota_raize', 1, 3, 160, 60, 15, 0, 5, 4, 4, 0, 1, 0, 2020, 0, NULL, 'toyota_raize.avif'),
    (12, 'Mazda CX-5', 'suv', 'mazda_cx-5', 1, 7, 200, 75, 15, 0, 5, NULL, 4, 0, 1, 0, 2018, 0, NULL, 'mazda_cx-5.avif'),
    (13, 'Toyota Estima', 'van', 'toyota_estima', 1, 8, 215, 80, 20, 0, 7, 5, 4, 0, 1, 0, 2018, 0, NULL, 'toyota_estima.avif'),
    (14, 'Jeep Wrangler', 'jeep', 'jeep_wrangler', 1, 9, 265, 100, 20, 0, 4, 2, 4, 1, 1, 0, 2019, 0, NULL, 'jeep_wrangler.avif'),
    (15, 'Toyota Yaris Cross', 'suv', 'toyota_yaris_cross', 1, 5, 175, 65, 15, 0, 4, 3, 4, 0, 1, 0, 2026, 0, 'toyota_yaris_cross.png', 'toyota_yaris_cross.png');
