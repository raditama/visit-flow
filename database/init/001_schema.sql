USE visit_flow;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('SALES', 'SUPERVISOR') NOT NULL DEFAULT 'SALES',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE entities (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    type VARCHAR(100) NOT NULL,
    segment ENUM('B2G', 'B2B') NOT NULL,
    region VARCHAR(100) NULL,
    source ENUM('MASTER', 'HISTORY') NOT NULL DEFAULT 'MASTER',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_entities_segment_name (segment, name),
    INDEX idx_entities_identity (name, type, segment)
) ENGINE=InnoDB;

CREATE TABLE activities (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id BIGINT UNSIGNED NOT NULL,
    sales_id BIGINT UNSIGNED NOT NULL,
    segment ENUM('B2G', 'B2B') NOT NULL,
    visit_date DATE NOT NULL,
    status ENUM('NOT_VISITED', 'VISITED')
        NOT NULL DEFAULT 'NOT_VISITED',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_activities_sales_visit_date (sales_id, visit_date),
    INDEX idx_activities_status_visit_date (status, visit_date),
    INDEX idx_activities_segment_visit_date (segment, visit_date),
    INDEX idx_activities_entity (entity_id),

    CONSTRAINT fk_activities_entity
        FOREIGN KEY (entity_id)
        REFERENCES entities(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_activities_sales
        FOREIGN KEY (sales_id)
        REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;
