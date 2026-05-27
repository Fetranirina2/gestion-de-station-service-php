CREATE TABLE IF NOT EXISTS settings (
    key_name VARCHAR(100) PRIMARY KEY,
    value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT IGNORE INTO settings (key_name, value, updated_at) VALUES
('station_name',        'Ma Station',      NOW()),
('station_address',     '',                NOW()),
('station_phone',       '',                NOW()),
('station_email',       '',                NOW()),
('currency',            'Ar',              NOW()),
('low_stock_threshold', '20',              NOW()),
('ticket_name',         'FuelMind AI',     NOW());
