
CREATE TABLE robot_state (
    id INT PRIMARY KEY,
    command CHAR(1) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO robot_state (id, command) VALUES (1, 'S');


CREATE TABLE voice_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    original_text   VARCHAR(500) NOT NULL, 
    language        VARCHAR(10)  NOT NULL, 
    matched_command VARCHAR(20)  DEFAULT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
