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

## Arquitectura

```
                 Red interna 172.17.138.0/24

  +-----------+   HTTP :80    +---------------------------+   TCP :3306   +---------------------+
  |  Cliente  | ------------> |  web-g02  172.17.138.154  | ------------> |  db-g02             |
  | navegador |               |                           |               |  172.17.138.138     |
  +-----------+               |  Nginx                    |               |                     |
                              |    | socket UNIX          |               |  MariaDB            |
                              |    v                      |               |   bind-address =    |
                              |  PHP-FPM 8.5              |               |   172.17.138.138    |
                              |   - index.php/detalle.php |               |                     |
                              |     (usuario app_g02)     |               |  Base lemp_g02      |
                              |   - phpMyAdmin            |               |   - categorias      |
                              |     (usuario admin_g02)   |               |   - libros          |
                              +---------------------------+               +---------------------+
                               UFW: 22 desde la red, 80                    UFW: 22 desde la red,
                                                                           3306 solo desde web-g02
```

- El navegador solo habla con Nginx en web-g02; nunca se conecta a la base de datos.
- Nginx entrega los archivos `.php` a PHP-FPM por el socket `/run/php/php8.5-fpm.sock`.
- El sitio y phpMyAdmin consultan a MariaDB en db-g02 por el puerto 3306, desde la IP de web-g02.
- `app_g02@172.17.138.154` solo tiene `SELECT` sobre `lemp_g02.*` (lo usa el sitio).
- `admin_g02@172.17.138.154` tiene `ALL PRIVILEGES` solo sobre `lemp_g02.*` (lo usa phpMyAdmin).

## Estructura del repositorio

```
lemp-g02/
├── README.md
├── db-g02/
│   ├── comandos.md          Comandos de db-g02 por fase
│   ├── schema.sql           Base lemp_g02, tablas y datos de ejemplo
│   └── config/
│       ├── 50-server.cnf    Configuración de MariaDB (bind-address)
│       ├── usuarios.sql     Usuarios y permisos (claves como <CLAVE>)
│       └── ufw-db.txt       Reglas de UFW
└── web-g02/
    ├── comandos.md          Comandos de web-g02 por fase
    ├── sitio/
    │   ├── index.php        Listado de libros
    │   └── detalle.php      Detalle de un libro (?id=N)
    └── config/
        ├── lemp-g02         Sitio de Nginx (/etc/nginx/sites-available/)
        ├── lemp-g02.php     Configuración de phpMyAdmin (/etc/phpmyadmin/conf.d/)
        ├── php-seguridad.md Ajuste expose_php y display_errors
        ├── db.php.modelo    Modelo de /etc/lemp-g02/db.php (clave como <CLAVE>)
        └── ufw-web.txt      Reglas de UFW
```

Ninguna contraseña, clave ni `blowfish_secret` real aparece en este repositorio: todas se reemplazaron por `<CLAVE>`.
