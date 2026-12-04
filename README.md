# 🛠️ Panel de control · IAW

Pequeño panel de administración hecho en **PHP** con **Bootstrap 5**, desarrollado para la asignatura de *Implantación de Aplicaciones Web (IAW)*.

Incluye un login con sesiones, páginas protegidas y una bandeja de mensajes de contacto.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap_5.3-7952B3?style=flat&logo=bootstrap&logoColor=white)

## ✨ Funcionalidades

- 🔐 **Login y logout** gestionados con `$_SESSION`
- 🚧 **Rutas protegidas**: si no hay sesión, redirige al login
- 📨 **Mensajes**: tabla con los mensajes de contacto recibidos
- 👤 **Perfil** de usuario
- 🌗 **Modo claro / oscuro / automático**
- 🧩 **Plantilla común** para todas las vistas (cabecera y menú reutilizables)

## 📁 Estructura

```
panel_control_iaw/
├── public/      # Punto de entrada: páginas accesibles desde el navegador
├── html/        # Vistas y plantilla (.html.php)
└── includes/    # Lógica compartida (control de sesión, datos)
```

Cada página de `public/` comprueba la sesión, define `$titulo` y `$vista`, y carga la plantilla de `html/`, que se encarga de pintar la vista correspondiente.

## 📝 Notas

Es un proyecto con fines didácticos: las credenciales están escritas en el código y los mensajes se cargan desde un array en `includes/mensajesarray.php`, sin base de datos.

---

Hecho por **Francisco** para IAW 💻
# panel-control
