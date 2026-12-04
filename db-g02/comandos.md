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
