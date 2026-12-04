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

---

## Fase 6. Seguridad (S1 a S5)

### S1. SSH sin root

Comprueba que el ingreso de root por SSH está desactivado (debe devolver `permitrootlogin no`).
```bash
sudo sshd -T | grep permitrootlogin
```

### S2. Firewall UFW

Niega todo el tráfico entrante y permite el saliente.
```bash
sudo ufw default deny incoming
sudo ufw default allow outgoing
```

Permite SSH solo desde la red interna.
```bash
sudo ufw allow from 172.17.138.0/24 to any port 22 proto tcp
```

Permite el puerto 3306 solo desde web-g02.
```bash
sudo ufw allow from 172.17.138.154 to any port 3306 proto tcp
```

Activa UFW y muestra las reglas.
```bash
sudo ufw enable
sudo ufw status verbose
```

Comprueba que UFW arranca solo al iniciar el sistema.
```bash
sudo systemctl is-enabled ufw
```

### S3. MariaDB escucha solo en la IP de db-g02

Debe mostrar `172.17.138.138:3306`.
```bash
sudo ss -tlnp | grep 3306
```

### S4 y S5. Usuarios de MariaDB

Comprueba que no hay usuarios anónimos ni root remoto, y los permisos de cada usuario.
```bash
sudo mariadb -e "SELECT user, host FROM mysql.user;"
sudo mariadb -e "SHOW GRANTS FOR 'app_g02'@'172.17.138.154';"
sudo mariadb -e "SHOW GRANTS FOR 'admin_g02'@'172.17.138.154';"
```

Comprueba que la base test ya no existe.
```bash
sudo mariadb -e "SHOW DATABASES;"
```

---

## Fase 7. Pruebas y reinicio

Comprueba que MariaDB y UFW están habilitados al arranque.
```bash
systemctl is-enabled mariadb ufw
```

Comprueba que en db-g02 no hay Nginx ni PHP instalados.
```bash
dpkg -l | grep -E 'nginx|php'
```

Reinicia el servidor (primero db-g02, luego web-g02) para comprobar que todo arranca solo.
```bash
sudo reboot
```

Después del reinicio, comprueba el tiempo encendido, el estado de MariaDB y el puerto.
```bash
uptime
systemctl status mariadb --no-pager
sudo ss -tlnp | grep 3306
```
