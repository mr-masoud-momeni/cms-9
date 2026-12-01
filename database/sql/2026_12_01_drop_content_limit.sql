-- Run only after deploying the code that uses plan_id.
-- Existing shop plans must already be assigned and verified.
ALTER TABLE `shops`
DROP COLUMN `content_limit`;
