

-- Table admin untuk login
CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Insert contoh data admin dengan password "admin123" (hash bcrypt)
INSERT INTO admin (username, password) VALUES 
('admin', 'admin1234');

-- Table mobil - daftar mobil dan stok tersedia
CREATE TABLE mobil (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_mobil VARCHAR(255) NOT NULL,
  stok INT NOT NULL DEFAULT 0
);

-- Table bookings - data pemesanan mobil
CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  mobil_id INT NOT NULL,
  user_id INT NOT NULL,  -- Tambahkan kolom user_id
  nama_pelanggan VARCHAR(255) NOT NULL,
  tgl_sewa DATE NOT NULL,
  lama_sewa INT NOT NULL,
  status ENUM('Pending', 'Dikonfirmasi', 'Selesai', 'Batal') NOT NULL DEFAULT 'Pending',
  FOREIGN KEY (mobil_id) REFERENCES mobil(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(users_id) ON DELETE CASCADE  -- Tambahkan foreign key untuk user_id
);

CREATE TABLE users ( users_id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, email varchar(255) not null );
ALTER TABLE mobil ADD COLUMN harga DECIMAL(10, 2) NOT NULL DEFAULT 0;
ALTER TABLE mobil ADD COLUMN gambar VARCHAR(255) DEFAULT NULL;
ALTER TABLE bookings ADD COLUMN total DECIMAL(10, 2) NOT NULL DEFAULT 0;


ALTER TABLE bookings
ADD COLUMN nomor_telepon VARCHAR(15) NOT NULL;