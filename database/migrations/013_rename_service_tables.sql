
-- ETHIOPIA ÉLITE
-- Migration 013: Rename partner service tables
--
-- IMPORTANT:
-- 1. Database backup must exist before execution.
-- 2. Run only once.
-- 3. Do not modify historical migrations.
-- 4. Existing records and foreign-key relationships must be preserved.

RENAME TABLE
    partner_services TO services,
    partner_service_prices TO service_prices,
    partner_service_destinations TO service_destinations,
    partner_service_itinerary_days TO service_itinerary_days,
    partner_service_booking_enquiries TO booking_enquiries,
    partner_service_payments TO booking_payments,
    partner_service_reviews TO service_reviews;
