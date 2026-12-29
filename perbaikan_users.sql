USE latihan_oop;
ALTER TABLE users ADD COLUMN IF NOT EXISTS password VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE users ADD COLUMN IF NOT EXISTS role VARCHAR(10) NOT NULL DEFAULT 'user';
-- akun lama tanpa password dihapus agar email bisa didaftarkan ulang
DELETE FROM users WHERE email = 'narachan@gmail.com' AND password = '';
