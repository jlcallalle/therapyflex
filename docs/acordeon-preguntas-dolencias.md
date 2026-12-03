# Acordeón de preguntas frecuentes en dolencias

Fecha: 30 de octubre de 2026.

## Cambio

Se añadieron estilos en `assets/css/style.css` para los bloques nativos de WordPress `core/details` dentro de `.contenido-dolencia`. Cada bloque muestra una pregunta desplegable y su respuesta, con borde, colores del tema y foco visible para navegación por teclado.

Se utiliza el comportamiento nativo de `<details>` y `<summary>`, sin JavaScript ni plugins adicionales. Se conserva el marcador nativo de apertura. Las preguntas pueden abrirse de forma independiente.

## Cómo utilizarlo

1. En el editor de una dolencia, conservar el encabezado H2 de Preguntas frecuentes.
2. Insertar un bloque **Detalles** por pregunta mediante `/detalles` o buscándolo en el selector de bloques.
3. Escribir la pregunta en el resumen del bloque.
4. Colocar la respuesta y sus enlaces a fuentes dentro del bloque.
5. Eliminar la pregunta y respuesta originales una vez copiados al bloque, para evitar duplicados.
6. Revisar la vista previa y guardar.

Los párrafos existentes no se convierten automáticamente. No se modificaron registros de la base de datos ni se publicó contenido.

## Verificación y alcance

Se revisó el diff con `git diff --check`. Los selectores se limitan a bloques Detalles en páginas de dolencias. Queda pendiente la comprobación visual con bloques reales: abrir/cerrar con ratón y teclado, revisar foco y presentación móvil. El editor de WordPress conserva su apariencia propia.
