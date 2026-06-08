-- Basic CRUD System — Countries Table
-- Run this SQL to create the database table used by the CRUD chapter.

CREATE TABLE countries (
    id int(11) NOT NULL,
    country_title varchar(255) NOT NULL,
    country_code varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE countries
    ADD PRIMARY KEY (id);

ALTER TABLE countries
    MODIFY id int(11) NOT NULL AUTO_INCREMENT;

-- Sample data to get you started
INSERT INTO countries (id, country_title, country_code) VALUES
(1, 'Australia', 'AU'),
(2, 'Belgium', 'BE'),
(3, 'Canada', 'CA'),
(4, 'Denmark', 'DK'),
(5, 'Finland', 'FI'),
(6, 'France', 'FR'),
(7, 'Germany', 'DE'),
(8, 'Ireland', 'IE'),
(9, 'Italy', 'IT'),
(10, 'Japan', 'JP'),
(11, 'Luxembourg', 'LU'),
(12, 'Monaco', 'MC'),
(13, 'Netherlands', 'NL'),
(14, 'New Zealand', 'NZ'),
(15, 'Norway', 'NO'),
(16, 'Portugal', 'PT'),
(17, 'Singapore', 'SG'),
(18, 'South Korea', 'KR'),
(19, 'Spain', 'ES'),
(20, 'Sweden', 'SE'),
(21, 'Switzerland', 'CH'),
(22, 'United Kingdom', 'GB'),
(23, 'United States', 'US');
