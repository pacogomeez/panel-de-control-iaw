# Panel de Control IAW

Panel de administración sencillo hecho con **PHP** y **Bootstrap 5** para la asignatura de *Implantación de Aplicaciones Web*.

## Funcionalidades

- Login y logout con sesiones (`$_SESSION`).
- Páginas protegidas: si no hay sesión, redirige al login.
- Bandeja de mensajes de contacto.
- Página de perfil.
- Modo claro / oscuro / automático.

## Estructura

```
panel_control/
├── public/     # Páginas accesibles desde el navegador
├── html/       # Vistas y plantilla común
└── includes/   # Lógica compartida (sesión y datos)
```

## Uso

1. Coloca el proyecto en tu servidor web (por ejemplo, dentro de `htdocs`).
2. Abre `public/index.php` en el navegador.
3. Credenciales de prueba:
   - Usuario: `francisco`
   - Contraseña: `1234`

## Notas

Proyecto didáctico: las credenciales están en el código y los mensajes se cargan desde un array, sin base de datos.

---

Hecho por **Francisco** para IAW.
