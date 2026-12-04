<?php
// /etc/phpmyadmin/conf.d/lemp-g02.php
// Configuracion propia de phpMyAdmin (no se edita config.inc.php del paquete).
// El blowfish_secret real (32 caracteres, openssl rand -hex 16) se reemplazo por <CLAVE>.

$cfg['blowfish_secret'] = '<CLAVE>';
$cfg['Servers'][$i]['host'] = '172.17.138.138';
$cfg['Servers'][$i]['port'] = 3306;
$cfg['Servers'][$i]['auth_type'] = 'cookie';
$cfg['Servers'][$i]['AllowRoot'] = false;
$cfg['Servers'][$i]['AllowNoPassword'] = false;
