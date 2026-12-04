-- Usuarios y permisos de la base lemp_g02 (ejecutado en db-g02 con: sudo mariadb)
-- Ambos usuarios solo pueden conectarse desde web-g02 (172.17.138.154).
-- Las contrasenas reales (14 caracteres o mas) se reemplazaron por <CLAVE>.

CREATE USER 'app_g02'@'172.17.138.154' IDENTIFIED BY '<CLAVE>';
CREATE USER 'admin_g02'@'172.17.138.154' IDENTIFIED BY '<CLAVE>';

-- app_g02: lo usa el sitio PHP, solo lectura
GRANT SELECT ON lemp_g02.* TO 'app_g02'@'172.17.138.154';

-- admin_g02: lo usa phpMyAdmin, control total solo sobre lemp_g02
GRANT ALL PRIVILEGES ON lemp_g02.* TO 'admin_g02'@'172.17.138.154';

FLUSH PRIVILEGES;

-- Verificacion
SHOW GRANTS FOR 'app_g02'@'172.17.138.154';
SHOW GRANTS FOR 'admin_g02'@'172.17.138.154';
SELECT user, host FROM mysql.user;
