-- The home page lineup (vehicles.landing_order) is now managed by the admin as 1, 2, 3… with no gaps or
-- duplicates, and only vehicles ticked "Showing" can be in it. Bring existing data in line once, without
-- changing what the home page shows (the old home page already left out vehicles that were not showing):
-- take those off the lineup, then renumber the rest in their current order (ties broken by id).
-- Data only; no schema change.

UPDATE vehicles SET landing_order = NULL WHERE showing = 0 AND landing_order IS NOT NULL;

UPDATE vehicles v
  JOIN (SELECT id, ROW_NUMBER() OVER (ORDER BY landing_order, id) AS n
          FROM vehicles WHERE landing_order IS NOT NULL) r ON r.id = v.id
   SET v.landing_order = r.n;
