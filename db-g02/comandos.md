# Comandos ejecutados en db-g02 (172.17.138.138)

Servidor de base de datos del grupo 02: MariaDB, base `lemp_g02`, usuarios `app_g02` y `admin_g02`.
En este servidor no se instala Nginx ni PHP.
Los comandos están en el orden en que se ejecutaron, agrupados por las fases del apartado 7 del proyecto.

---

## Fase 1. Preparación

### 1.1 Actualizar el sistema

Actualiza la lista de paquetes e instala las actualizaciones disponibles.
```bash
sudo apt update
sudo apt upgrade -y
```

Reinicia el servidor para aplicar las actualizaciones.
```bash
sudo reboot
```

### 1.2 Nombre de equipo y zona horaria

Cambia el nombre del equipo a db-g02.
```bash
sudo hostnamectl set-hostname db-g02
```

Edita /etc/hosts para dejar la línea `127.0.1.1 db-g02`.
```bash
sudo nano /etc/hosts
```

Configura la zona horaria America/Guayaquil y la verifica.
```bash
sudo timedatectl set-timezone America/Guayaquil
timedatectl
```

### 1.3 Conectividad con web-g02

Comprueba la conectividad con el servidor web (web-g02).
```bash
ping -c 4 172.17.138.154
```

---

## Fase 2. Servidor de base de datos

### 2.1 Instalar MariaDB

Instala el servidor MariaDB desde el repositorio de Ubuntu.
```bash
sudo apt install -y mariadb-server
```

Comprueba que MariaDB está activo.
```bash
systemctl status mariadb --no-pager
```

Habilita MariaDB para que arranque al iniciar el sistema.
```bash
sudo systemctl enable mariadb
```

### 2.2 Asegurar la instalación (S4)

Elimina usuarios anónimos, la base test y el acceso remoto de root.
```bash
sudo mariadb-secure-installation
```

### 2.3 bind-address (S3)

Hace una copia de seguridad del archivo de configuración original.
```bash
sudo cp /etc/mysql/mariadb.conf.d/50-server.cnf /etc/mysql/mariadb.conf.d/50-server.cnf.bak
```

Cambia `bind-address = 172.17.138.138` para escuchar solo en la IP de db-g02 (archivo en `config/50-server.cnf`).
```bash
sudo nano /etc/mysql/mariadb.conf.d/50-server.cnf
```

Reinicia MariaDB para aplicar el cambio.
```bash
sudo systemctl restart mariadb
```

Comprueba que escucha en 172.17.138.138:3306 (no en 0.0.0.0 ni en 127.0.0.1).
```bash
sudo ss -tlnp | grep 3306
```

### 2.4 Base, tablas y datos (schema.sql)

Crea el script con la base, las tablas y los datos de ejemplo (contenido en `schema.sql`).
```bash
nano schema.sql
```

Ejecuta el script como root local de MariaDB.
```bash
sudo mariadb < schema.sql
```

Comprueba las tablas y la cantidad de registros (11 libros y 5 categorías).
```bash
sudo mariadb -e "USE lemp_g02; SHOW TABLES; SELECT COUNT(*) FROM libros; SELECT COUNT(*) FROM categorias;"
```

### 2.5 Usuarios y permisos (S5)

Entra a MariaDB como root local (solo desde db-g02).
```bash
sudo mariadb
```

Crea los dos usuarios limitados a la IP de web-g02, les da los permisos mínimos y los verifica (sentencias en `config/usuarios.sql`).
```sql
CREATE USER 'app_g02'@'172.17.138.154' IDENTIFIED BY '<CLAVE>';
CREATE USER 'admin_g02'@'172.17.138.154' IDENTIFIED BY '<CLAVE>';
GRANT SELECT ON lemp_g02.* TO 'app_g02'@'172.17.138.154';
GRANT ALL PRIVILEGES ON lemp_g02.* TO 'admin_g02'@'172.17.138.154';
FLUSH PRIVILEGES;
SHOW GRANTS FOR 'app_g02'@'172.17.138.154';
SHOW GRANTS FOR 'admin_g02'@'172.17.138.154';
SELECT user, host FROM mysql.user;
EXIT;
```

---

## Fases 3, 4 y 5. Servidor web, sitio y phpMyAdmin

No aplican en db-g02: se ejecutan en web-g02 (ver `web-g02/comandos.md`).
