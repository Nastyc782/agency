-- Database schema for Digital Marketing Agency platform

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    balance DECIMAL(15,2) NOT NULL DEFAULT 0,
    referral_code VARCHAR(50) UNIQUE,
    referred_by BIGINT UNSIGNED NULL,
    status ENUM('active','blocked') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_referred_by FOREIGN KEY (referred_by) REFERENCES users(id)
);

CREATE TABLE packages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(15,2) NOT NULL,
    daily_income DECIMAL(15,2) NOT NULL,
    duration_days INT NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE user_packages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    package_id BIGINT UNSIGNED NOT NULL,
    daily_income DECIMAL(15,2) NOT NULL,
    remaining_days INT NOT NULL,
    status ENUM('active','completed') NOT NULL DEFAULT 'active',
    auto_start_time TIMESTAMP NULL,
    auto_end_time TIMESTAMP NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_packages_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_user_packages_package FOREIGN KEY (package_id) REFERENCES packages(id)
);

CREATE TABLE deposits (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL DEFAULT 'mtn',
    status ENUM('pending','success','failed') NOT NULL DEFAULT 'pending',
    trans_id VARCHAR(100),
    proof VARCHAR(255),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_deposits_user FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE withdrawals (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    status ENUM('pending','approved','declined') NOT NULL DEFAULT 'pending',
    admin_note VARCHAR(255),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_withdrawals_user FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE referral_bonuses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    inviter_id BIGINT UNSIGNED NOT NULL,
    referred_user_id BIGINT UNSIGNED NOT NULL,
    deposit_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_ref_bonus_inviter FOREIGN KEY (inviter_id) REFERENCES users(id),
    CONSTRAINT fk_ref_bonus_referred FOREIGN KEY (referred_user_id) REFERENCES users(id),
    CONSTRAINT fk_ref_bonus_deposit FOREIGN KEY (deposit_id) REFERENCES deposits(id)
);

CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    type VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_activity_user FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE admin_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id BIGINT UNSIGNED NOT NULL,
    action VARCHAR(100) NOT NULL,
    target VARCHAR(255),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_admin_logs_admin FOREIGN KEY (admin_id) REFERENCES users(id)
);

CREATE TABLE kyc_profiles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    national_id VARCHAR(100) NOT NULL,
    document_type ENUM('id_card','passport') NOT NULL,
    document_image VARCHAR(255) NOT NULL,
    selfie_image VARCHAR(255) NOT NULL,
    status ENUM('not_submitted','pending','verified','rejected') NOT NULL DEFAULT 'pending',
    admin_note VARCHAR(255),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_kyc_user FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE fee_settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    deposit_fee_percent DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    withdrawal_fee_percent DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    withdrawal_fee_fixed DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO fee_settings (deposit_fee_percent, withdrawal_fee_percent, withdrawal_fee_fixed)
VALUES (0.00, 0.00, 0.00);

-- Seed base investment packages
INSERT INTO packages (name, price, daily_income, duration_days) VALUES
('DMA1', 10000, 1000, 10),
('DMA2', 25000, 2000, 10),
('DMA3', 40000, 4500, 15),
('DMA4', 50000, 6000, 20);




