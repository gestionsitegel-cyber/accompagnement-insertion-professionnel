CREATE DATABASE IF NOT EXISTS insertion_gel_sud
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE insertion_gel_sud;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS follow_ups;
DROP TABLE IF EXISTS coaching_actions;
DROP TABLE IF EXISTS coach_assignments;
DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS journey_results;
DROP TABLE IF EXISTS result_rules;
DROP TABLE IF EXISTS scores;
DROP TABLE IF EXISTS scoring_rules;
DROP TABLE IF EXISTS answers;
DROP TABLE IF EXISTS questionnaire_sessions;
DROP TABLE IF EXISTS journey_events;
DROP TABLE IF EXISTS journey_steps;
DROP TABLE IF EXISTS journeys;
DROP TABLE IF EXISTS logic_rule_actions;
DROP TABLE IF EXISTS logic_rule_conditions;
DROP TABLE IF EXISTS logic_rules;
DROP TABLE IF EXISTS question_options;
DROP TABLE IF EXISTS questions;
DROP TABLE IF EXISTS questionnaire_sections;
DROP TABLE IF EXISTS questionnaire_versions;
DROP TABLE IF EXISTS questionnaires;
DROP TABLE IF EXISTS beneficiary_documents;
DROP TABLE IF EXISTS enterprises;
DROP TABLE IF EXISTS beneficiaries;
DROP TABLE IF EXISTS permission_role;
DROP TABLE IF EXISTS role_user;
DROP TABLE IF EXISTS permissions;
DROP TABLE IF EXISTS roles;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;


/* =========================================================
   1. USERS
   ========================================================= */

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(150) NOT NULL,

    email VARCHAR(191) NOT NULL UNIQUE,

    email_verified_at TIMESTAMP NULL,

    password VARCHAR(255) NOT NULL,

    remember_token VARCHAR(100) NULL,

    is_active BOOLEAN NOT NULL DEFAULT TRUE,

    last_login_at TIMESTAMP NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    INDEX idx_users_active (is_active),
    INDEX idx_users_last_login (last_login_at)
) ENGINE=InnoDB;


/* =========================================================
   2. ROLES
   ========================================================= */

CREATE TABLE roles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL UNIQUE,

    code VARCHAR(100) NOT NULL UNIQUE,

    description TEXT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;


/* =========================================================
   3. PERMISSIONS
   ========================================================= */

CREATE TABLE permissions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(150) NOT NULL UNIQUE,

    code VARCHAR(150) NOT NULL UNIQUE,

    description TEXT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;


/* =========================================================
   4. ROLE_USER
   ========================================================= */

CREATE TABLE role_user (
    role_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,

    PRIMARY KEY (role_id, user_id),

    CONSTRAINT fk_role_user_role
        FOREIGN KEY (role_id)
        REFERENCES roles(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_role_user_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;


/* =========================================================
   5. PERMISSION_ROLE
   ========================================================= */

CREATE TABLE permission_role (
    permission_id BIGINT UNSIGNED NOT NULL,
    role_id BIGINT UNSIGNED NOT NULL,

    PRIMARY KEY (permission_id, role_id),

    CONSTRAINT fk_permission_role_permission
        FOREIGN KEY (permission_id)
        REFERENCES permissions(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_permission_role_role
        FOREIGN KEY (role_id)
        REFERENCES roles(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;


/* =========================================================
   6. BENEFICIARIES
   ========================================================= */

CREATE TABLE beneficiaries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    reference_code VARCHAR(50) NOT NULL UNIQUE,

    first_name VARCHAR(100) NOT NULL,

    last_name VARCHAR(100) NOT NULL,

    phone VARCHAR(30) NOT NULL,

    email VARCHAR(191) NULL,

    city VARCHAR(120) NULL,

    needs TEXT NULL,

    objectives TEXT NULL,

    goals TEXT NULL,

    status VARCHAR(30) NOT NULL DEFAULT 'ACTIVE',

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    INDEX idx_beneficiaries_name (last_name, first_name),
    INDEX idx_beneficiaries_phone (phone),
    INDEX idx_beneficiaries_email (email),
    INDEX idx_beneficiaries_city (city),
    INDEX idx_beneficiaries_status (status)
) ENGINE=InnoDB;


/* =========================================================
   7. ENTERPRISES
   ========================================================= */

CREATE TABLE enterprises (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    beneficiary_id BIGINT UNSIGNED NULL,

    name VARCHAR(200) NOT NULL,

    responsible_name VARCHAR(200) NOT NULL,

    responsible_gender VARCHAR(20) NULL,

    phone VARCHAR(30) NULL,

    email VARCHAR(191) NULL,

    commune VARCHAR(120) NULL,

    department VARCHAR(120) NULL,

    creation_year YEAR NULL,

    legal_form VARCHAR(100) NULL,

    ifu VARCHAR(100) NULL,

    rccm VARCHAR(100) NULL,

    main_sector VARCHAR(100) NULL,

    main_activity VARCHAR(255) NULL,

    employee_count INT UNSIGNED NOT NULL DEFAULT 0,

    women_count INT UNSIGNED NOT NULL DEFAULT 0,

    young_count INT UNSIGNED NOT NULL DEFAULT 0,

    annual_revenue DECIMAL(18,2) NULL,

    main_market VARCHAR(50) NULL,

    qr_code VARCHAR(191) NULL UNIQUE,

    latitude DECIMAL(10,7) NULL,

    longitude DECIMAL(10,7) NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_enterprises_beneficiary
        FOREIGN KEY (beneficiary_id)
        REFERENCES beneficiaries(id)
        ON DELETE SET NULL,

    INDEX idx_enterprises_name (name),
    INDEX idx_enterprises_legal_form (legal_form),
    INDEX idx_enterprises_sector (main_sector),
    INDEX idx_enterprises_commune (commune),
    INDEX idx_enterprises_department (department),
    INDEX idx_enterprises_rccm (rccm),
    INDEX idx_enterprises_ifu (ifu)
) ENGINE=InnoDB;


/* =========================================================
   8. BENEFICIARY DOCUMENTS
   ========================================================= */

CREATE TABLE beneficiary_documents (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    beneficiary_id BIGINT UNSIGNED NOT NULL,

    journey_id BIGINT UNSIGNED NULL,

    document_type VARCHAR(50) NOT NULL,

    original_name VARCHAR(255) NOT NULL,

    file_path VARCHAR(500) NOT NULL,

    mime_type VARCHAR(100) NULL,

    file_size BIGINT UNSIGNED NULL,

    uploaded_by BIGINT UNSIGNED NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_documents_beneficiary
        FOREIGN KEY (beneficiary_id)
        REFERENCES beneficiaries(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_documents_uploader
        FOREIGN KEY (uploaded_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_documents_beneficiary (beneficiary_id),
    INDEX idx_documents_type (document_type)
) ENGINE=InnoDB;


/* =========================================================
   9. QUESTIONNAIRES
   ========================================================= */

CREATE TABLE questionnaires (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(200) NOT NULL,

    code VARCHAR(100) NOT NULL UNIQUE,

    description TEXT NULL,

    status VARCHAR(30) NOT NULL DEFAULT 'DRAFT',

    created_by BIGINT UNSIGNED NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_questionnaires_creator
        FOREIGN KEY (created_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_questionnaires_status (status)
) ENGINE=InnoDB;


/* =========================================================
   10. QUESTIONNAIRE VERSIONS
   ========================================================= */

CREATE TABLE questionnaire_versions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    questionnaire_id BIGINT UNSIGNED NOT NULL,

    version VARCHAR(30) NOT NULL,

    description TEXT NULL,

    status VARCHAR(30) NOT NULL DEFAULT 'DRAFT',

    published_at TIMESTAMP NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_questionnaire_versions_questionnaire
        FOREIGN KEY (questionnaire_id)
        REFERENCES questionnaires(id)
        ON DELETE CASCADE,

    UNIQUE KEY uq_questionnaire_version
        (questionnaire_id, version),

    INDEX idx_questionnaire_versions_status (status)
) ENGINE=InnoDB;


/* =========================================================
   11. QUESTIONNAIRE SECTIONS
   ========================================================= */

CREATE TABLE questionnaire_sections (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    questionnaire_version_id BIGINT UNSIGNED NOT NULL,

    title VARCHAR(255) NOT NULL,

    code VARCHAR(100) NOT NULL,

    description TEXT NULL,

    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_sections_version
        FOREIGN KEY (questionnaire_version_id)
        REFERENCES questionnaire_versions(id)
        ON DELETE CASCADE,

    UNIQUE KEY uq_section_code
        (questionnaire_version_id, code),

    INDEX idx_sections_order
        (questionnaire_version_id, sort_order)
) ENGINE=InnoDB;


/* =========================================================
   12. QUESTIONS
   ========================================================= */

CREATE TABLE questions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    questionnaire_section_id BIGINT UNSIGNED NOT NULL,

    code VARCHAR(100) NOT NULL,

    label TEXT NOT NULL,

    description TEXT NULL,

    question_type VARCHAR(50) NOT NULL,

    is_required BOOLEAN NOT NULL DEFAULT TRUE,

    score_enabled BOOLEAN NOT NULL DEFAULT FALSE,

    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    metadata JSON NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_questions_section
        FOREIGN KEY (questionnaire_section_id)
        REFERENCES questionnaire_sections(id)
        ON DELETE CASCADE,

    UNIQUE KEY uq_question_code
        (questionnaire_section_id, code),

    INDEX idx_questions_order
        (questionnaire_section_id, sort_order),

    INDEX idx_questions_type (question_type)
) ENGINE=InnoDB;


/* =========================================================
   13. QUESTION OPTIONS
   ========================================================= */

CREATE TABLE question_options (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    question_id BIGINT UNSIGNED NOT NULL,

    code VARCHAR(100) NOT NULL,

    label VARCHAR(255) NOT NULL,

    numeric_value DECIMAL(10,2) NULL,

    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    metadata JSON NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_options_question
        FOREIGN KEY (question_id)
        REFERENCES questions(id)
        ON DELETE CASCADE,

    UNIQUE KEY uq_option_code
        (question_id, code),

    INDEX idx_options_order
        (question_id, sort_order)
) ENGINE=InnoDB;


/* =========================================================
   14. LOGIC RULES
   ========================================================= */

CREATE TABLE logic_rules (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    questionnaire_version_id BIGINT UNSIGNED NOT NULL,

    name VARCHAR(200) NOT NULL,

    code VARCHAR(100) NOT NULL,

    priority INT NOT NULL DEFAULT 0,

    match_type VARCHAR(20) NOT NULL DEFAULT 'ALL',

    is_active BOOLEAN NOT NULL DEFAULT TRUE,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_logic_rules_version
        FOREIGN KEY (questionnaire_version_id)
        REFERENCES questionnaire_versions(id)
        ON DELETE CASCADE,

    UNIQUE KEY uq_logic_rule_code
        (questionnaire_version_id, code),

    INDEX idx_logic_rules_active
        (questionnaire_version_id, is_active, priority)
) ENGINE=InnoDB;


/* =========================================================
   15. LOGIC RULE CONDITIONS
   ========================================================= */

CREATE TABLE logic_rule_conditions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    logic_rule_id BIGINT UNSIGNED NOT NULL,

    question_id BIGINT UNSIGNED NOT NULL,

    operator VARCHAR(30) NOT NULL,

    comparison_value JSON NOT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_conditions_rule
        FOREIGN KEY (logic_rule_id)
        REFERENCES logic_rules(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_conditions_question
        FOREIGN KEY (question_id)
        REFERENCES questions(id)
        ON DELETE CASCADE,

    INDEX idx_conditions_rule (logic_rule_id),
    INDEX idx_conditions_question (question_id)
) ENGINE=InnoDB;


/* =========================================================
   16. LOGIC RULE ACTIONS
   ========================================================= */

CREATE TABLE logic_rule_actions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    logic_rule_id BIGINT UNSIGNED NOT NULL,

    action_type VARCHAR(50) NOT NULL,

    target_type VARCHAR(50) NULL,

    target_id BIGINT UNSIGNED NULL,

    action_value JSON NULL,

    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_actions_rule
        FOREIGN KEY (logic_rule_id)
        REFERENCES logic_rules(id)
        ON DELETE CASCADE,

    INDEX idx_actions_rule (logic_rule_id),
    INDEX idx_actions_target (target_type, target_id)
) ENGINE=InnoDB;


/* =========================================================
   17. JOURNEYS
   ========================================================= */

CREATE TABLE journeys (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    beneficiary_id BIGINT UNSIGNED NOT NULL,

    journey_type VARCHAR(100) NOT NULL,

    status VARCHAR(30) NOT NULL DEFAULT 'IN_PROGRESS',

    started_at TIMESTAMP NULL,

    completed_at TIMESTAMP NULL,

    current_step_id BIGINT UNSIGNED NULL,

    metadata JSON NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_journeys_beneficiary
        FOREIGN KEY (beneficiary_id)
        REFERENCES beneficiaries(id)
        ON DELETE CASCADE,

    INDEX idx_journeys_beneficiary (beneficiary_id),
    INDEX idx_journeys_type (journey_type),
    INDEX idx_journeys_status (status)
) ENGINE=InnoDB;


/* =========================================================
   18. JOURNEY STEPS
   ========================================================= */

CREATE TABLE journey_steps (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    journey_id BIGINT UNSIGNED NOT NULL,

    questionnaire_version_id BIGINT UNSIGNED NULL,

    step_key VARCHAR(100) NOT NULL,

    title VARCHAR(255) NULL,

    step_type VARCHAR(50) NOT NULL,

    status VARCHAR(30) NOT NULL DEFAULT 'PENDING',

    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    started_at TIMESTAMP NULL,

    completed_at TIMESTAMP NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_journey_steps_journey
        FOREIGN KEY (journey_id)
        REFERENCES journeys(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_journey_steps_questionnaire
        FOREIGN KEY (questionnaire_version_id)
        REFERENCES questionnaire_versions(id)
        ON DELETE SET NULL,

    UNIQUE KEY uq_journey_step
        (journey_id, step_key),

    INDEX idx_journey_steps_status
        (journey_id, status),

    INDEX idx_journey_steps_order
        (journey_id, sort_order)
) ENGINE=InnoDB;


/* =========================================================
   19. JOURNEYS -> CURRENT STEP FK
   ========================================================= */

ALTER TABLE journeys
    ADD CONSTRAINT fk_journeys_current_step
        FOREIGN KEY (current_step_id)
        REFERENCES journey_steps(id)
        ON DELETE SET NULL;


/* =========================================================
   20. JOURNEY EVENTS
   ========================================================= */

CREATE TABLE journey_events (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    journey_id BIGINT UNSIGNED NOT NULL,

    event_type VARCHAR(100) NOT NULL,

    from_step_id BIGINT UNSIGNED NULL,

    to_step_id BIGINT UNSIGNED NULL,

    triggered_by_user_id BIGINT UNSIGNED NULL,

    payload JSON NULL,

    created_at TIMESTAMP NULL,

    CONSTRAINT fk_journey_events_journey
        FOREIGN KEY (journey_id)
        REFERENCES journeys(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_journey_events_from_step
        FOREIGN KEY (from_step_id)
        REFERENCES journey_steps(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_journey_events_to_step
        FOREIGN KEY (to_step_id)
        REFERENCES journey_steps(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_journey_events_user
        FOREIGN KEY (triggered_by_user_id)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_journey_events_journey (journey_id),
    INDEX idx_journey_events_type (event_type)
) ENGINE=InnoDB;


/* =========================================================
   21. QUESTIONNAIRE SESSIONS
   ========================================================= */

CREATE TABLE questionnaire_sessions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    journey_id BIGINT UNSIGNED NOT NULL,

    questionnaire_version_id BIGINT UNSIGNED NOT NULL,

    journey_step_id BIGINT UNSIGNED NULL,

    status VARCHAR(30) NOT NULL DEFAULT 'IN_PROGRESS',

    started_at TIMESTAMP NULL,

    completed_at TIMESTAMP NULL,

    last_activity_at TIMESTAMP NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_sessions_journey
        FOREIGN KEY (journey_id)
        REFERENCES journeys(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_sessions_questionnaire
        FOREIGN KEY (questionnaire_version_id)
        REFERENCES questionnaire_versions(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_sessions_step
        FOREIGN KEY (journey_step_id)
        REFERENCES journey_steps(id)
        ON DELETE SET NULL,

    INDEX idx_sessions_journey (journey_id),
    INDEX idx_sessions_status (status)
) ENGINE=InnoDB;


/* =========================================================
   22. ANSWERS
   ========================================================= */

CREATE TABLE answers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    questionnaire_session_id BIGINT UNSIGNED NOT NULL,

    question_id BIGINT UNSIGNED NOT NULL,

    selected_option_id BIGINT UNSIGNED NULL,

    value JSON NULL,

    text_value TEXT NULL,

    numeric_value DECIMAL(18,4) NULL,

    answered_at TIMESTAMP NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_answers_session
        FOREIGN KEY (questionnaire_session_id)
        REFERENCES questionnaire_sessions(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_answers_question
        FOREIGN KEY (question_id)
        REFERENCES questions(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_answers_option
        FOREIGN KEY (selected_option_id)
        REFERENCES question_options(id)
        ON DELETE SET NULL,

    UNIQUE KEY uq_session_question
        (questionnaire_session_id, question_id),

    INDEX idx_answers_question (question_id)
) ENGINE=InnoDB;


/* =========================================================
   23. SCORING RULES
   ========================================================= */

CREATE TABLE scoring_rules (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    questionnaire_version_id BIGINT UNSIGNED NOT NULL,

    section_id BIGINT UNSIGNED NULL,

    question_id BIGINT UNSIGNED NULL,

    operator VARCHAR(30) NOT NULL,

    comparison_value JSON NOT NULL,

    points DECIMAL(10,2) NOT NULL DEFAULT 0,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_scoring_rules_version
        FOREIGN KEY (questionnaire_version_id)
        REFERENCES questionnaire_versions(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_scoring_rules_section
        FOREIGN KEY (section_id)
        REFERENCES questionnaire_sections(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_scoring_rules_question
        FOREIGN KEY (question_id)
        REFERENCES questions(id)
        ON DELETE SET NULL,

    INDEX idx_scoring_version
        (questionnaire_version_id),

    INDEX idx_scoring_question
        (question_id)
) ENGINE=InnoDB;


/* =========================================================
   24. SCORES
   ========================================================= */

CREATE TABLE scores (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    questionnaire_session_id BIGINT UNSIGNED NOT NULL,

    section_id BIGINT UNSIGNED NULL,

    score_type VARCHAR(50) NOT NULL,

    score DECIMAL(10,2) NOT NULL DEFAULT 0,

    max_score DECIMAL(10,2) NULL,

    percentage DECIMAL(7,2) NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_scores_session
        FOREIGN KEY (questionnaire_session_id)
        REFERENCES questionnaire_sessions(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_scores_section
        FOREIGN KEY (section_id)
        REFERENCES questionnaire_sections(id)
        ON DELETE SET NULL,

    INDEX idx_scores_session (questionnaire_session_id),
    INDEX idx_scores_section (section_id)
) ENGINE=InnoDB;


/* =========================================================
   25. RESULT RULES
   ========================================================= */

CREATE TABLE result_rules (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    questionnaire_version_id BIGINT UNSIGNED NOT NULL,

    name VARCHAR(200) NOT NULL,

    min_score DECIMAL(10,2) NULL,

    max_score DECIMAL(10,2) NULL,

    result_code VARCHAR(100) NOT NULL,

    result_label VARCHAR(255) NOT NULL,

    description TEXT NULL,

    action_type VARCHAR(100) NULL,

    target_journey_type VARCHAR(100) NULL,

    priority INT NOT NULL DEFAULT 0,

    is_active BOOLEAN NOT NULL DEFAULT TRUE,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_result_rules_version
        FOREIGN KEY (questionnaire_version_id)
        REFERENCES questionnaire_versions(id)
        ON DELETE CASCADE,

    INDEX idx_result_rules_version
        (questionnaire_version_id, priority),

    INDEX idx_result_rules_score
        (min_score, max_score)
) ENGINE=InnoDB;


/* =========================================================
   26. JOURNEY RESULTS
   ========================================================= */

CREATE TABLE journey_results (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    journey_id BIGINT UNSIGNED NOT NULL,

    questionnaire_session_id BIGINT UNSIGNED NULL,

    result_rule_id BIGINT UNSIGNED NULL,

    global_score DECIMAL(10,2) NULL,

    result_code VARCHAR(100) NULL,

    result_label VARCHAR(255) NULL,

    interpretation TEXT NULL,

    recommended_action TEXT NULL,

    target_journey_type VARCHAR(100) NULL,

    generated_at TIMESTAMP NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_journey_results_journey
        FOREIGN KEY (journey_id)
        REFERENCES journeys(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_journey_results_session
        FOREIGN KEY (questionnaire_session_id)
        REFERENCES questionnaire_sessions(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_journey_results_rule
        FOREIGN KEY (result_rule_id)
        REFERENCES result_rules(id)
        ON DELETE SET NULL,

    INDEX idx_results_journey (journey_id),
    INDEX idx_results_code (result_code)
) ENGINE=InnoDB;


/* =========================================================
   27. REPORTS
   ========================================================= */

CREATE TABLE reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    beneficiary_id BIGINT UNSIGNED NOT NULL,

    journey_id BIGINT UNSIGNED NOT NULL,

    report_type VARCHAR(100) NOT NULL,

    title VARCHAR(255) NOT NULL,

    content JSON NOT NULL,

    generated_by BIGINT UNSIGNED NULL,

    generated_at TIMESTAMP NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_reports_beneficiary
        FOREIGN KEY (beneficiary_id)
        REFERENCES beneficiaries(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_reports_journey
        FOREIGN KEY (journey_id)
        REFERENCES journeys(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_reports_user
        FOREIGN KEY (generated_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_reports_beneficiary (beneficiary_id),
    INDEX idx_reports_journey (journey_id),
    INDEX idx_reports_type (report_type)
) ENGINE=InnoDB;


/* =========================================================
   28. COACH ASSIGNMENTS
   ========================================================= */

CREATE TABLE coach_assignments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    coach_id BIGINT UNSIGNED NOT NULL,

    beneficiary_id BIGINT UNSIGNED NOT NULL,

    journey_id BIGINT UNSIGNED NULL,

    assigned_by BIGINT UNSIGNED NULL,

    status VARCHAR(30) NOT NULL DEFAULT 'ACTIVE',

    assigned_at TIMESTAMP NULL,

    ended_at TIMESTAMP NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_assignments_coach
        FOREIGN KEY (coach_id)
        REFERENCES users(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_assignments_beneficiary
        FOREIGN KEY (beneficiary_id)
        REFERENCES beneficiaries(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_assignments_journey
        FOREIGN KEY (journey_id)
        REFERENCES journeys(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_assignments_assigned_by
        FOREIGN KEY (assigned_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_assignments_coach (coach_id),
    INDEX idx_assignments_beneficiary (beneficiary_id),
    INDEX idx_assignments_status (status)
) ENGINE=InnoDB;


/* =========================================================
   29. COACHING ACTIONS
   ========================================================= */

CREATE TABLE coaching_actions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    beneficiary_id BIGINT UNSIGNED NOT NULL,

    coach_id BIGINT UNSIGNED NOT NULL,

    journey_id BIGINT UNSIGNED NULL,

    action_type VARCHAR(50) NOT NULL,

    title VARCHAR(255) NOT NULL,

    description TEXT NULL,

    action_date DATETIME NOT NULL,

    status VARCHAR(30) NOT NULL DEFAULT 'COMPLETED',

    notes TEXT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_coaching_actions_beneficiary
        FOREIGN KEY (beneficiary_id)
        REFERENCES beneficiaries(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_coaching_actions_coach
        FOREIGN KEY (coach_id)
        REFERENCES users(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_coaching_actions_journey
        FOREIGN KEY (journey_id)
        REFERENCES journeys(id)
        ON DELETE SET NULL,

    INDEX idx_coaching_actions_beneficiary (beneficiary_id),
    INDEX idx_coaching_actions_coach (coach_id),
    INDEX idx_coaching_actions_type (action_type),
    INDEX idx_coaching_actions_date (action_date)
) ENGINE=InnoDB;


/* =========================================================
   30. FOLLOW UPS
   ========================================================= */

CREATE TABLE follow_ups (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    beneficiary_id BIGINT UNSIGNED NOT NULL,

    coach_id BIGINT UNSIGNED NULL,

    journey_id BIGINT UNSIGNED NULL,

    scheduled_at DATETIME NULL,

    completed_at DATETIME NULL,

    status VARCHAR(30) NOT NULL DEFAULT 'PLANNED',

    notes TEXT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_followups_beneficiary
        FOREIGN KEY (beneficiary_id)
        REFERENCES beneficiaries(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_followups_coach
        FOREIGN KEY (coach_id)
        REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_followups_journey
        FOREIGN KEY (journey_id)
        REFERENCES journeys(id)
        ON DELETE SET NULL,

    INDEX idx_followups_beneficiary (beneficiary_id),
    INDEX idx_followups_coach (coach_id),
    INDEX idx_followups_status (status),
    INDEX idx_followups_scheduled (scheduled_at)
) ENGINE=InnoDB;


/* =========================================================
   31. AUDIT LOGS
   ========================================================= */

CREATE TABLE audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT UNSIGNED NULL,

    action VARCHAR(100) NOT NULL,

    auditable_type VARCHAR(150) NULL,

    auditable_id BIGINT UNSIGNED NULL,

    old_values JSON NULL,

    new_values JSON NULL,

    ip_address VARCHAR(45) NULL,

    user_agent TEXT NULL,

    created_at TIMESTAMP NULL,

    CONSTRAINT fk_audit_logs_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_audit_user (user_id),
    INDEX idx_audit_action (action),
    INDEX idx_audit_target
        (auditable_type, auditable_id),
    INDEX idx_audit_created (created_at)
) ENGINE=InnoDB;