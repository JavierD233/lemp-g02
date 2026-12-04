# lemp-g02 · Pila LEMP en dos servidores

Proyecto del primer parcial de Administración de Sistemas Operativos.
Implementación de una pila LEMP (Linux, Nginx, MariaDB, PHP) repartida en dos servidores Ubuntu Server 26.04, con un sitio PHP dinámico (catálogo de libros) y phpMyAdmin.

## Grupo

**Grupo 02**

| Integrante | Rol | Usuario de GitHub |
|---|---|---|
| Javier Diaz | Coordinación e informe | @JavierD233 |
| Antonella Alban | Servidor de base de datos | @AntonellaAlban123 |
| Henry Quitio | Servidor web y PHP | @stivenquitio03-prog |
| Elkin Castillo | Seguridad y pruebas | @elkincon04 |

## Servidores

| Hostname | IP | Función | Software |
|---|---|---|---|
| web-g02 | 172.17.138.154 | Servidor web y administración con phpMyAdmin | nginx, php8.5-fpm, php-mysql, phpmyadmin |
| db-g02 | 172.17.138.138 | Servidor de base de datos | mariadb-server |

- Sitio: `http://lemp-g02.internal/`
- phpMyAdmin: `http://lemp-g02.internal/phpmyadmin`
- Los clientes resuelven `lemp-g02.internal` con la línea `172.17.138.154 lemp-g02.internal` en su `/etc/hosts`.
