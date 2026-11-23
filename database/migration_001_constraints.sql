-- =====================================================================
-- CampusCarpool - migration 001: data-integrity constraints
-- Run ONCE on your EXISTING database (phpMyAdmin -> campuscarpool -> SQL).
-- Fresh installs do NOT need this: database/campuscarpool.sql already has it.
-- =====================================================================
USE campuscarpool;

-- ---------------------------------------------------------------------
-- STEP 1 - DIAGNOSE (read-only). Look at the results before continuing.
-- ---------------------------------------------------------------------

-- 1a. Rides whose seat counter disagrees with reality.
--     Rule: available_seats = total_seats - (sum of ACCEPTED seats)
SELECT r.ride_id, r.status, r.total_seats, r.available_seats,
       COALESCE(SUM(CASE WHEN b.status = 'accepted' THEN b.seats_requested END), 0) AS accepted_seats,
       r.total_seats - COALESCE(SUM(CASE WHEN b.status = 'accepted' THEN b.seats_requested END), 0) AS should_be
FROM rides r
LEFT JOIN bookings b ON b.ride_id = r.ride_id
GROUP BY r.ride_id
HAVING r.available_seats <> should_be;

-- 1b. Rows that would violate the new constraints (each should return 0 rows).
SELECT ride_id, total_seats, available_seats, fare FROM rides
 WHERE total_seats NOT BETWEEN 1 AND 8 OR available_seats > total_seats OR fare < 0;
SELECT booking_id, seats_requested FROM bookings WHERE seats_requested < 1;

-- >>> If 1b returned ANY rows: STOP and fix them by hand first (these are
-- >>> human decisions, so the script will not guess). For example:
-- >>>   UPDATE rides    SET total_seats = 3, available_seats = 3 WHERE ride_id = 11;
-- >>>   UPDATE rides    SET fare = 0 WHERE ride_id = 11;
-- >>>   UPDATE bookings SET seats_requested = 1 WHERE booking_id = 14;
-- >>> or DELETE the row if it is just test junk. Then re-run this whole file.

-- ---------------------------------------------------------------------
-- STEP 2 - REPAIR counters (safe: recomputes from the bookings table).
-- Only touches ACTIVE rides; cancelled/completed rides are history.
-- ---------------------------------------------------------------------
UPDATE rides r
SET r.available_seats = GREATEST(0, LEAST(r.total_seats,
      r.total_seats - COALESCE((SELECT SUM(b.seats_requested) FROM bookings b
                                WHERE b.ride_id = r.ride_id AND b.status = 'accepted'), 0)))
WHERE r.status = 'active';

-- Cancelled rides: the whole car is "free" again, and it must satisfy the CHECK.
UPDATE rides SET available_seats = LEAST(available_seats, total_seats) WHERE status <> 'active';

-- ---------------------------------------------------------------------
-- STEP 3 - ADD CONSTRAINTS (fails if STEP 1b still shows bad rows)
-- ---------------------------------------------------------------------
ALTER TABLE rides
  ADD CONSTRAINT chk_rides_total_seats     CHECK (total_seats BETWEEN 1 AND 8),
  ADD CONSTRAINT chk_rides_available_seats CHECK (available_seats <= total_seats),
  ADD CONSTRAINT chk_rides_fare            CHECK (fare >= 0);

ALTER TABLE bookings
  ADD CONSTRAINT chk_bookings_seats        CHECK (seats_requested >= 1);
