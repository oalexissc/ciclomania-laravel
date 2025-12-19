# Sistema de Reparaciones – Ciclo Manía

Este proyecto es un sistema web desarrollado en Laravel para la gestión de reparaciones de bicicletas del taller Ciclo Manía.

El sistema permite reemplazar el registro manual en libretas, facilitando el control de las reparaciones y evitando la pérdida de información.

---

## Caso de Estudio

Cliente: Ciclo Manía  
Usuario: Andrés, técnico y dueño del taller

### Problema

En el taller, las reparaciones se registraban en una libreta física. Esto generaba varios inconvenientes, como confusión sobre a quién pertenecía cada bicicleta, dificultad para ver las reparaciones pendientes y deterioro de la libreta por el uso diario.

### Solución

Se desarrolló un sistema web que permite registrar, consultar y actualizar las reparaciones de bicicletas de forma clara y organizada, accesible tanto desde computadora como desde teléfono celular.

---

## Funcionalidades

- Registro de reparaciones con:
    - Tipo de bicicleta
    - Marca
    - Descripción de la reparación
    - Nombre del dueño
    - Teléfono
- Estados de la reparación:
    - Esperando
    - Trabajando
    - Lista
    - Recogida
- Fecha de ingreso automática
- Edición de información en caso de errores
- Visualización clara del estado de cada reparación
- Diseño adaptable a dispositivos móviles
- Conservación del historial (no se eliminan registros)

---

## Tecnologías Utilizadas

- Laravel
- PHP
- MySQL
- Bootstrap
- Blade
- Git y GitHub

---

## Uso del Sistema

Al ingresar al sistema se muestra el listado de reparaciones.  
Desde el botón “Nueva reparación” se pueden registrar bicicletas.  
Cada reparación puede editarse para corregir datos o cambiar su estado.  
Cuando la bicicleta es retirada, el estado se cambia a “Recogida”, manteniendo el historial.

---

## Decisiones de Diseño

El sistema no implementa autenticación de usuarios, ya que está pensado para uso interno del taller.  
No se eliminan reparaciones para conservar un registro histórico.  
La interfaz se diseñó de forma simple para facilitar su uso en el entorno del taller.

---

## Autor

Oscar Alexis  
GitHub: https://github.com/oalexissc

---

## Capturas

### Base de datos
![Base de datos](screenshots/bddciclo.png)

### Listado de reparaciones
![Listado de reparaciones](screenshots/reparaciones.png)

### Edición de reparación
![Edición de reparación](screenshots/editar.png)
