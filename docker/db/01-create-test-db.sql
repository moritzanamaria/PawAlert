-- Runs only on the first start of an empty database volume.
-- Creates a separate database for automated tests, so tests never touch development data.
CREATE DATABASE pawalert_test OWNER pawalert;

\connect pawalert_test
CREATE EXTENSION IF NOT EXISTS postgis;