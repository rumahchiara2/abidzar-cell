-- ============================================================
-- ROLE-BASED ACCESS CONTROL (RBAC) MIGRATION
-- ============================================================
-- This migration converts the boolean `is_admin` field to a `role` field
-- with three specific roles: admin, owner, cashier

-- Step 1: Add the new 'role' column (if not exists)
-- Modify tbl_pegawai to add role column
ALTER TABLE `tbl_pegawai` 
ADD COLUMN `role` VARCHAR(20) NOT NULL DEFAULT 'cashier' 
AFTER `is_admin`;

-- Step 2: Migrate existing data from is_admin to role
-- Convert is_admin = 1 to role = 'admin'
UPDATE `tbl_pegawai` SET `role` = 'admin' WHERE `is_admin` = 1;
-- Keep is_admin = 0 as role = 'cashier' (default)

-- Step 3: Add role descriptions (optional: for reference)
-- Role permissions:
-- - admin: Create users and assign roles. Cannot make transactions.
-- - owner: Add/edit/delete products. View transaction history. Cannot make transactions.
-- - cashier: Handle all transactions. Cannot add/edit/delete products.

-- Step 4: Verify the migration
SELECT id_pegawai, username, nama_pegawai, is_admin, role FROM tbl_pegawai LIMIT 5;

-- Note: After verification, you may optionally drop is_admin column:
-- ALTER TABLE `tbl_pegawai` DROP COLUMN `is_admin`;
