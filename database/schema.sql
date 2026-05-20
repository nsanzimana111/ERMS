CREATE DATABASE IF NOT EXISTS ERMS;
USE ERMS;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS job_positions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    position_name VARCHAR(255) NOT NULL,
    department VARCHAR(255) NOT NULL,
    required_qualifications TEXT NOT NULL,
    descriptions TEXT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS applicants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_position_id BIGINT UNSIGNED NOT NULL,
    applicant_name VARCHAR(255) NOT NULL,
    national_id VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    contact_number VARCHAR(50) NOT NULL,
    application_date DATE NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT applicants_job_position_id_foreign FOREIGN KEY (job_position_id) REFERENCES job_positions(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS marks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    applicant_id BIGINT UNSIGNED NOT NULL,
    job_position_id BIGINT UNSIGNED NOT NULL,
    score INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY marks_applicant_position_unique (applicant_id, job_position_id),
    CONSTRAINT marks_applicant_id_foreign FOREIGN KEY (applicant_id) REFERENCES applicants(id) ON DELETE CASCADE,
    CONSTRAINT marks_job_position_id_foreign FOREIGN KEY (job_position_id) REFERENCES job_positions(id) ON DELETE CASCADE
);
