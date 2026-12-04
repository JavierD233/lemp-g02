# Comandos ejecutados en web-g02 (172.17.138.154)

Servidor web del grupo 02: Nginx, PHP-FPM 8.5, php-mysql y phpMyAdmin.
Los comandos están en el orden en que se ejecutaron, agrupados por las fases del apartado 7 del proyecto.
Cada comando tiene una línea que explica para qué sirve.

---

## Fase 1. Preparación

### 1.1 Actualizar el sistema

Actualiza la lista de paquetes e instala las actualizaciones disponibles.
```bash
sudo apt update && sudo apt upgrade -y
```

Reinicia el servidor para aplicar las actualizaciones (kernel y servicios).
```bash
sudo reboot
```

### 1.2 Revisión del acceso SSH

Muestra la huella de la clave del servidor para comprobarla en la primera conexión SSH.
```bash
ssh-keygen -lf /etc/ssh/ssh_host_ed25519_key.pub
```

Comprueba que el servicio SSH y su socket están activos.
```bash
systemctl status ssh
systemctl status ssh.socket
```

Comprueba que SSH escucha en el puerto 22.
```bash
sudo ss -tlnp | grep :22
```

Muestra la versión de OpenSSH instalada.
```bash
ssh -V
```

Lista los archivos de configuración de SSH y la carpeta de archivos adicionales.
```bash
ls -l /etc/ssh/
ls -l /etc/ssh/sshd_config.d/
```

Comprueba que sshd_config incluye los archivos de sshd_config.d.
```bash
grep -i include /etc/ssh/sshd_config
```

Muestra la configuración efectiva de SSH en las directivas de seguridad.
```bash
sudo sshd -T | grep -Ei '^(port|permitrootlogin|passwordauthentication|pubkeyauthentication|kbdinteractiveauthentication|maxauthtries|logingracetime|x11forwarding)'
```

Muestra los usuarios conectados y los ingresos SSH aceptados hoy.
```bash
who
sudo journalctl -u ssh --since today | grep -i accepted
```

Revisa la carpeta .ssh, sus permisos y las claves públicas autorizadas.
```bash
ls -ld ~/.ssh
ls -l ~/.ssh/authorized_keys
cat ~/.ssh/authorized_keys
```

### 1.3 Endurecimiento de SSH

Busca dónde está definida la directiva PasswordAuthentication.
```bash
grep -ri "PasswordAuthentication" /etc/ssh/sshd_config.d/
```

Edita el banner que se muestra antes de iniciar sesión.
```bash
sudo nano /etc/issue.net
```

Crea el archivo propio de configuración de SSH (root deshabilitado, banner y límites de autenticación).
```bash
sudo nano /etc/ssh/sshd_config.d/10-aso.conf
```

Valida la sintaxis de la configuración de SSH antes de reiniciar.
```bash
sudo sshd -t
```

Reinicia SSH para aplicar los cambios.
```bash
sudo systemctl restart ssh
```

Comprueba la configuración efectiva, incluido el banner.
```bash
sudo sshd -T | grep -Ei '^(permitrootlogin|passwordauthentication|pubkeyauthentication|kbdinteractiveauthentication|maxauthtries|logingracetime|x11forwarding|banner)'
```

Revisa los intentos de ingreso (aceptados, fallidos y usuarios inválidos) y los últimos ingresos.
```bash
sudo journalctl -u ssh --since today | grep -Ei 'accepted|invalid user|failed|closed'
last -a | head
```

Edita la configuración principal de SSH y la lista de claves autorizadas del usuario.
```bash
sudo nano /etc/ssh/sshd_config
nano ~/.ssh/authorized_keys
```

Reinicia SSH para aplicar los cambios.
```bash
sudo systemctl restart ssh
```

### 1.4 Nombre de equipo y zona horaria

Edita /etc/hosts para dejar la línea `127.0.1.1 web-g02`.
```bash
sudo nano /etc/hosts
```

Cambia el nombre del equipo a web-g02.
```bash
sudo hostnamectl set-hostname web-g02
```

Configura la zona horaria America/Guayaquil y la verifica.
```bash
sudo timedatectl set-timezone America/Guayaquil
timedatectl
```

Actualiza de nuevo el sistema antes de instalar los servicios.
```bash
sudo apt update
sudo apt upgrade -y
```

### 1.5 Conectividad con db-g02

Comprueba la conectividad con el servidor de base de datos (db-g02).
```bash
ping -c 4 172.17.138.138
```

---

## Fase 2. Servidor de base de datos

No aplica en web-g02: MariaDB se instala solo en db-g02 (ver `db-g02/comandos.md`).

---

## Fase 3. Servidor web

### 3.1 Instalar Nginx, PHP-FPM y php-mysql

Instala Nginx, PHP-FPM y el conector de PHP para MySQL/MariaDB.
```bash
sudo apt install -y nginx php-fpm php-mysql
```

Habilita Nginx para que arranque al iniciar el sistema y revisa su estado.
```bash
sudo systemctl enable nginx
sudo systemctl status nginx
```

Muestra la versión de PHP instalada (8.5).
```bash
php -v
```

Muestra el socket real de PHP-FPM (php8.5-fpm.sock), que se usa en fastcgi_pass.
```bash
ls /run/php/
```

Muestra la versión de Nginx.
```bash
nginx -v
```

Cuenta los paquetes de Apache instalados (debe ser 0).
```bash
dpkg -l | grep -c apache2
```

Habilita PHP-FPM al arranque y revisa su estado.
```bash
sudo systemctl enable php8.5-fpm
sudo systemctl status php8.5-fpm
```

### 3.2 Estructura del sitio

Crea el directorio público del sitio.
```bash
sudo mkdir -p /var/www/lemp-g02/public
```

Asigna propietario root y grupo www-data (Nginx/PHP leen por grupo).
```bash
sudo chown -R root:www-data /var/www/lemp-g02
```

Deja permisos 750: el grupo www-data lee, otros usuarios no tienen acceso.
```bash
sudo chmod -R 750 /var/www/lemp-g02
```

Comprueba propietario y permisos del directorio.
```bash
ls -ld /var/www/lemp-g02
```

### 3.3 Sitio de Nginx lemp-g02

Desactiva el sitio default de Nginx.
```bash
sudo rm /etc/nginx/sites-enabled/default
```

Crea el sitio lemp-g02 (contenido en `config/lemp-g02`).
```bash
sudo nano /etc/nginx/sites-available/lemp-g02
```

Activa el sitio con un enlace simbólico en sites-enabled.
```bash
sudo ln -s /etc/nginx/sites-available/lemp-g02 /etc/nginx/sites-enabled/lemp-g02
```

Valida la configuración de Nginx y, si es correcta, la recarga.
```bash
sudo nginx -t
sudo systemctl reload nginx
```

Comprueba que en sites-enabled solo está lemp-g02.
```bash
ls -l /etc/nginx/sites-enabled/
```

### 3.4 Resolución del nombre lemp-g02.internal

Agrega el nombre del sitio apuntando a la IP de web-g02 (para usar curl localmente).
```bash
echo "172.17.138.154 lemp-g02.internal" | sudo tee -a /etc/hosts
```

Comprueba el contenido de /etc/hosts.
```bash
cat /etc/hosts
```

### 3.5 Prueba de PHP con info.php temporal

Crea un info.php temporal para comprobar que Nginx ejecuta PHP.
```bash
echo '<?php phpinfo();' | sudo tee /var/www/lemp-g02/public/info.php
```

Comprueba que el archivo se creó.
```bash
sudo ls -l /var/www/lemp-g02/public/
```

Ajusta el sitio de Nginx, valida y recarga.
```bash
sudo nano /etc/nginx/sites-available/lemp-g02
sudo nginx -t
sudo systemctl reload nginx
```

Revisa el estado de PHP-FPM y el log de errores del sitio.
```bash
sudo systemctl status php8.5-fpm
sudo tail -n 30 /var/log/nginx/error_lemp-g02.log
```

Lista el contenido del directorio público con permisos.
```bash
sudo ls -la /var/www/lemp-g02/public/
```

Crea un index.php de prueba.
```bash
echo '<?php echo "Servidor LEMP funcionando correctamente"; ?>' | sudo tee /var/www/lemp-g02/public/index.php
```

Restablece propietario y permisos del sitio.
```bash
sudo chown -R root:www-data /var/www/lemp-g02
sudo chmod -R 750 /var/www/lemp-g02
```

Valida y recarga Nginx.
```bash
sudo nginx -t
sudo systemctl reload nginx
```

Elimina info.php al terminar la prueba (requisito S7) y comprueba que ya no existe.
```bash
sudo rm /var/www/lemp-g02/public/info.php
sudo ls /var/www/lemp-g02/public/
```

---

## Fase 4. Sitio dinámico

### 4.1 Credenciales fuera del directorio público (S6)

Crea el directorio de configuración del sitio fuera de public.
```bash
sudo mkdir -p /etc/lemp-g02
```

Crea el archivo de credenciales de app_g02 (modelo en `config/db.php.modelo`).
```bash
sudo nano /etc/lemp-g02/db.php
```

Asigna propietario root y grupo www-data al directorio y al archivo.
```bash
sudo chown root:www-data /etc/lemp-g02
sudo chown root:www-data /etc/lemp-g02/db.php
```

Permisos 750 al directorio y 640 al archivo: solo root escribe y www-data lee.
```bash
sudo chmod 750 /etc/lemp-g02
sudo chmod 640 /etc/lemp-g02/db.php
```

Comprueba que se ve `-rw-r----- root www-data`.
```bash
sudo ls -l /etc/lemp-g02/db.php
```

### 4.2 Páginas del sitio

Crea la página del listado (código en `sitio/index.php`).
```bash
sudo nano /var/www/lemp-g02/public/index.php
```

Crea la página del detalle (código en `sitio/detalle.php`).
```bash
sudo nano /var/www/lemp-g02/public/detalle.php
```

### 4.3 Permisos y revisión

Propietario root y grupo www-data para todo el sitio.
```bash
sudo chown -R root:www-data /var/www/lemp-g02
```

Directorios con 750 y archivos con 640.
```bash
sudo find /var/www/lemp-g02 -type d -exec chmod 750 {} \;
sudo find /var/www/lemp-g02 -type f -exec chmod 640 {} \;
```

Revisa el log de errores del sitio para detectar fallos de conexión con la base.
```bash
sudo tail -n 30 /var/log/nginx/error_lemp-g02.log
sudo tail -n 20 /var/log/nginx/error_lemp-g02.log
```

---

## Fase 5. phpMyAdmin

### 5.1 Instalación (después de Nginx)

Simula la instalación para comprobar que no arrastra Apache.
```bash
apt install -s phpmyadmin | grep -i apache
```

Instala phpMyAdmin. En el asistente no se marca ningún servidor web y se responde No a dbconfig-common.
```bash
sudo apt install -y phpmyadmin
```

Comprueba que no quedó instalado apache2 ni lighttpd.
```bash
dpkg -l | grep -E 'apache2|lighttpd'
```

Comprueba las extensiones de PHP que requiere phpMyAdmin.
```bash
php -m | grep -E 'mbstring|xml|curl|zip|mysqli'
```

Instala las extensiones que faltaban y vuelve a comprobar.
```bash
sudo apt install -y php-mbstring php-xml php-curl php-zip
php -m | grep -E 'mbstring|xml|curl|zip|mysqli'
```

### 5.2 Publicación con enlace simbólico

Publica phpMyAdmin dentro del directorio público del sitio.
```bash
sudo ln -s /usr/share/phpmyadmin /var/www/lemp-g02/public/phpmyadmin
```

Comprueba el enlace simbólico.
```bash
sudo ls -l /var/www/lemp-g02/public/
```

### 5.3 Configuración propia en conf.d

Genera el blowfish_secret de 32 caracteres.
```bash
openssl rand -hex 16
```

Crea la configuración propia de phpMyAdmin (contenido en `config/lemp-g02.php`).
```bash
sudo nano /etc/phpmyadmin/conf.d/lemp-g02.php
```

Propietario root, grupo www-data y permisos 640 (contiene el blowfish_secret).
```bash
sudo chown root:www-data /etc/phpmyadmin/conf.d/lemp-g02.php
sudo chmod 640 /etc/phpmyadmin/conf.d/lemp-g02.php
```

### 5.4 Bloque /phpmyadmin en Nginx

Agrega el bloque `location ^~ /phpmyadmin` (con allow/deny y su propio manejo de .php), valida y recarga.
```bash
sudo nano /etc/nginx/sites-available/lemp-g02
sudo nginx -t
sudo systemctl reload nginx
```

Revisa el log de acceso del sitio.
```bash
sudo tail -n 10 /var/log/nginx/access_lemp-g02.log
```

Depuración del bloque de phpMyAdmin: se editó el sitio, se revisó el log de errores y la configuración cargada.
```bash
sudo nano /etc/nginx/sites-available/lemp-g02
sudo tail -n 10 /var/log/nginx/error_lemp-g02.log
sudo nginx -T | grep -n -A 15 -B 5 phpmyadmin
```

Ciclo de corrección (se repitió varias veces): editar, validar y recargar.
```bash
sudo nano /etc/nginx/sites-available/lemp-g02
sudo nginx -t
sudo systemctl reload nginx
```

Muestra las IP de las interfaces para comprobar la red permitida en allow.
```bash
ip addr
```

Último ajuste del bloque, validación y recarga.
```bash
sudo nano /etc/nginx/sites-available/lemp-g02
sudo nginx -t
sudo systemctl reload nginx
```

### 5.5 Revisión de db.php

Revisa permisos y contenido del archivo de credenciales.
```bash
sudo ls -l /etc/lemp-g02/db.php
sudo nano /etc/lemp-g02/db.php
```

---

## Fase 6. Seguridad (S1 a S8)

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

Permite HTTP para los clientes del sitio.
```bash
sudo ufw allow 80/tcp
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

### S6. Credenciales fuera de public

Comprueba propietario root, grupo www-data y permisos 640.
```bash
sudo ls -l /etc/lemp-g02/db.php
```

### S7. Nginx y PHP sin información sensible

Aplica `expose_php = Off` y `display_errors = Off` en el php.ini de FPM y de CLI.
```bash
for f in /etc/php/8.5/fpm/php.ini /etc/php/8.5/cli/php.ini; do
  sudo sed -i 's/^;*[[:space:]]*expose_php[[:space:]]*=.*/expose_php = Off/' $f
  sudo sed -i 's/^;*[[:space:]]*display_errors[[:space:]]*=.*/display_errors = Off/' $f
done
```

Reinicia PHP-FPM y recarga Nginx para aplicar los cambios.
```bash
sudo systemctl restart php8.5-fpm
sudo nginx -t && sudo systemctl reload nginx
```

Comprueba que la cabecera no muestra la versión de Nginx.
```bash
curl -sI http://lemp-g02.internal | head
```

Comprueba los valores de PHP.
```bash
php -i | grep -E 'expose_php|display_errors'
```

Comprueba que los archivos ocultos se bloquean (403 o 404).
```bash
curl -s -o /dev/null -w '%{http_code}\n' http://lemp-g02.internal/.env
```

Comprueba que info.php no existe.
```bash
sudo ls /var/www/lemp-g02/public/
```

### S8. phpMyAdmin solo con admin_g02

Desde el navegador del cliente, en `http://lemp-g02.internal/phpmyadmin`: el ingreso con `admin_g02` funciona; con `root` o sin contraseña es rechazado (AllowRoot y AllowNoPassword en false en `config/lemp-g02.php`).

---

## Fase 7. Pruebas y reinicio

### 7.1 Pruebas de conectividad con db-g02

Comprueba la conectividad con db-g02.
```bash
ping -c 4 172.17.138.138
```

Prueba que el puerto 3306 de db-g02 está abierto desde web-g02 (sin instalar nada).
```bash
timeout 3 bash -c '</dev/tcp/172.17.138.138/3306' && echo "ABIERTO" || echo "CERRADO"
```

Misma prueba del puerto 3306 con netcat.
```bash
nc -vz -w 3 172.17.138.138 3306
```

### 7.2 Pruebas del sitio

Detalle con id no numérico: debe responder 400.
```bash
curl -i "http://lemp-g02.internal/detalle.php?id=abc"
```

Detalle con id inexistente: debe responder 404.
```bash
curl -i "http://lemp-g02.internal/detalle.php?id=9999"
```

Muestra las cabeceras del sitio (sin versión de Nginx).
```bash
curl -sI http://lemp-g02.internal
```

### 7.3 Prueba de reinicio

Reinicia el servidor para comprobar que todo arranca solo.
```bash
sudo reboot
```

Después del reinicio, comprueba que Nginx y PHP-FPM arrancaron solos.
```bash
sudo systemctl status nginx
sudo systemctl status php8.5-fpm
```

Comprueba que los servicios están habilitados al arranque.
```bash
systemctl is-enabled nginx php8.5-fpm ufw
```

### 7.4 Ajuste final del diseño del sitio

Revisa el contenido del directorio público.
```bash
sudo ls -la /var/www/lemp-g02/public/
```

Edita index.php y detalle.php con el diseño final (código en `sitio/`), valida y recarga Nginx.
```bash
sudo nano /var/www/lemp-g02/public/index.php
sudo nano /var/www/lemp-g02/public/detalle.php
sudo nginx -t
sudo systemctl reload nginx
```

Comprueba que Nginx sigue activo.
```bash
sudo systemctl status nginx
```
