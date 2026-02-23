Aquí tienes el contenido formateado específicamente para un archivo README.md de GitHub. He estructurado la información basándome en las funciones técnicas y el diseño que definiste en el código.

Markdown
# Top Posts Revista PRO 🚀

**Top Posts Revista PRO** es un plugin ligero y potente para WordPress diseñado para mejorar el "engagement" y la navegación contextual. Muestra los artículos más populares de la categoría que el usuario está leyendo actualmente, utilizando un sistema de rastreo de visitas propio y un diseño moderno estilo magazine.

## ✨ Características Principales

* **Rastreador de Visitas Nativo:** Registra las visitas automáticamente en la tabla `postmeta` bajo la clave `g_views_weekly_count`.
* **Filtro Inteligente:** Evita contar visitas de administradores o usuarios con permisos de gestión para mantener estadísticas reales.
* **Contextualización Automática:** Detecta la categoría del post actual y filtra las recomendaciones para que sean 100% relevantes al lector.
* **Diseño Premium (CSS Integrado):**
    * **Post Destacado:** El primer elemento incluye un badge de categoría, imagen con efecto de zoom y título sobre un gradiente oscuro.
    * **Lista Lateral:** Los siguientes posts muestran una miniatura compacta con fecha formateada.
* **Sistema de Frescura (Reset Semanal):** Incluye una tarea programada (`WP-Cron`) que reinicia el contador de visitas cada semana para asegurar que el contenido popular siempre sea actual.

## 🛠️ Instalación

1.  Descarga el repositorio como un archivo `.zip`.
2.  En tu panel de WordPress, ve a **Plugins > Añadir nuevo > Subir plugin**.
3.  Selecciona el archivo descargado y haz clic en **Instalar ahora**.
4.  Activa el plugin.
5.  Ve a **Apariencia > Widgets** y añade el widget **"★ Top Revista + Rastreador"** a tu Sidebar.

## ⚙️ Especificaciones Técnicas

| Componente | Detalle |
| :--- | :--- |
| **Versión** | 1.5 |
| **Meta Key** | `g_views_weekly_count` |
| **Frecuencia de Reinicio** | Semanal (`weekly`) |
| **Estilos** | CSS inyectado en `wp_head` |
| **Exclusión** | Excluye automáticamente el post actual de la lista para evitar duplicidad |

## 🎨 Personalización de Diseño

El plugin utiliza clases de CSS específicas que puedes sobrescribir en tu tema:

* `.g-main-item`: Contenedor del post destacado.
* `.g-badge`: Etiqueta de la categoría (Color por defecto: `#FF3B30`).
* `.g-list-row`: Estructura de la lista de posts secundarios.

---
**Desarrollado por:** [leivas.me](https://leivas.me)
