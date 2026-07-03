CREATE DATABASE IF NOT EXISTS db_restoran;
USE db_restoran;

CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('Makanan', 'Minuman', 'Cemilan') NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    photo VARCHAR(255),
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO menu_items (name, category, price, description, is_available) VALUES
('Nasi Goreng Spesial', 'Makanan', 25000.00, 'Nasi goreng dengan telur, ayam, dan sayuran segar', 1),
('Mie Goreng Jawa', 'Makanan', 22000.00, 'Mie goreng khas Jawa dengan bumbu rempah pilihan', 1),
('Ayam Bakar Madu', 'Makanan', 35000.00, 'Ayam bakar dengan olesan madu dan kecap', 1),
('Es Teh Manis', 'Minuman', 5000.00, 'Teh manis segar dengan es batu', 1),
('Jus Alpukat', 'Minuman', 12000.00, 'Jus alpukat segar dengan susu coklat', 1),
('Es Campur', 'Minuman', 15000.00, 'Es campur dengan berbagai topping segar', 1),
('Kentang Goreng', 'Cemilan', 15000.00, 'Kentang goreng crispy dengan saus sambal', 1),
('Pisang Goreng', 'Cemilan', 10000.00, 'Pisang goreng crispy dengan topping keju dan coklat', 1);
