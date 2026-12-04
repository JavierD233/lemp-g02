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
