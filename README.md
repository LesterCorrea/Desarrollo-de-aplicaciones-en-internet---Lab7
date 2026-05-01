# Biblioteca Digital – Tecsup

## Descripción General

El sistema de Biblioteca Digital permite gestionar un catálogo de libros digitales.  
El usuario puede agregar, visualizar, editar y eliminar libros almacenados en la base de datos.

---

# 1️. Caso de Uso: Agregar Libro

## Actor
Administrador

## Descripción
Permite registrar un nuevo libro en el sistema ingresando sus datos.

## Flujo Principal
1. El usuario accede al formulario de registro.
2. Ingresa título, autor, año, editorial, especialidad y URL.
3. Presiona el botón "Guardar".
4. El sistema almacena la información en la base de datos.
5. El sistema redirige al listado de libros.

## Resultado Esperado
El libro queda registrado correctamente en el sistema.

## Captura 
![Caso de Uso Agregar](img/agregar.png)

---

# 2️. Caso de Uso: Ver Lista de Libros

## Actor
Usuario / Administrador

## Descripción
Permite visualizar todos los libros registrados en el catálogo.

## Flujo Principal
1. El usuario accede a la opción "Ver Catálogo".
2. El sistema consulta la base de datos.
3. El sistema muestra la lista de libros registrados.
4. Si no existen libros, se muestra un mensaje indicando que no hay registros.

## Resultado Esperado
El usuario visualiza correctamente los libros almacenados.

## Captura 
![Caso de Uso Ver Lista](img/ver_lista.png)

---

# 3️. Caso de Uso: Editar Libro

## Actor
Administrador

## Descripción
Permite modificar la información de un libro existente.

## Flujo Principal
1. El administrador selecciona la opción "Editar".
2. El sistema muestra el formulario con los datos actuales.
3. El administrador modifica la información.
4. Presiona el botón "Actualizar".
5. El sistema guarda los cambios y redirige al listado.

## Resultado Esperado
El libro queda actualizado correctamente.

## Captura 
![Caso de Uso Editar](img/editar.png)

---

# 4️. Caso de Uso: Eliminar Libro

## Actor
Administrador

## Descripción
Permite eliminar un libro del sistema.

## Flujo Principal
1. El administrador selecciona la opción "Eliminar".
2. El sistema solicita confirmación.
3. El administrador confirma la acción.
4. El sistema elimina el registro de la base de datos.
5. El sistema actualiza el listado.

## Resultado Esperado
El libro es eliminado correctamente del sistema.

## Captura 
![Caso de Uso Eliminar](img/eliminar.png)

---

# 5️. Caso de Uso: Leer Libro

## Actor
Usuario

## Descripción
Permite acceder al recurso digital del libro mediante su URL.

## Flujo Principal
1. El usuario selecciona la opción "Leer libro".
2. El sistema redirige al enlace almacenado en la base de datos.
3. El recurso digital se abre en una nueva pestaña.

## Resultado Esperado
El usuario accede correctamente al libro digital.

## Captura 
![Caso de Uso Leer Libro](img/leer.png)

---

# Conclusión

El sistema de Biblioteca Digital implementa los principales casos de uso necesarios para la gestión de un catálogo digital, permitiendo operaciones CRUD seguras mediante consultas preparadas en PHP y MySQL.