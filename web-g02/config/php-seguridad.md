# Ajuste de PHP (requisito S7)

Archivos modificados en web-g02 (PHP 8.5):

- `/etc/php/8.5/fpm/php.ini` (lo usa PHP-FPM, es decir, el sitio)
- `/etc/php/8.5/cli/php.ini` (lo usa `php -i`, con el que se verifica)

Valores aplicados en ambos archivos:

```ini
expose_php = Off
display_errors = Off
```

- `expose_php = Off`: quita la cabecera `X-Powered-By`, para no revelar la versión de PHP.
- `display_errors = Off`: los errores no se muestran en el navegador (podrían revelar rutas, consultas o credenciales); quedan solo en el log.

Verificación:

```bash
php -i | grep -E 'expose_php|display_errors'
curl -sI http://lemp-g02.internal
```

Resultado esperado: `expose_php => Off => Off`, `display_errors => Off => Off`, y la cabecera `Server: nginx` sin número de versión ni `X-Powered-By`.
