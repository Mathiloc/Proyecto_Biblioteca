# Sistem de biblioteca
# 🤖 Agent Guidelines and Project Context: Library Session Management

## 🎯 **Objetivo Principal**

Desarrollar un sistema de gestión de biblioteca enfocado en el **Control de Sesiones de Computadora** y la **Gestión CRUD de Estudiantes**.

---

## 🛠️ **Estándares de Codificación**

* **1. Convención de Nombres (Variables y Propiedades):**
    * Todas las variables, parámetros, y propiedades de clases **DEBEN** utilizar la convención **`camelCase`** (Ejemplos: `idEstudiante`, `codigoPc`, `fechaHoraInicio`).
* **2. Comentarios de Código:**
    * Después de implementar o modificar una **función, método, clase, o bloque de lógica de negocio significativo**, se **DEBE** añadir un comentario conciso en el código explicando el propósito del bloque o la naturaleza del cambio realizado.
* **3.Patrón de diseño:**
    * MVC: Model View Controller
---

## 💾 **Información de la Base de Datos**

* **Ruta del Archivo SQL:**
    * `E:\2025\DESARROLLO_SOFTWARE\PROYECTOS\TERMINADOS\CalidadSoftware\Proyecto_Biblioteca\Context\biblioteca.sql`
* **Tecnología de Frontend:**
    * Se debe tener en cuenta que la interfaz de usuario se **reestructurará a MDBootstrap (Material Design for Bootstrap)**.
* **Lenguaje de Desarrollo:**
    * PHP.

---

## 📚 **Funcionalidades Requeridas del Sistema**

### 1. **Gestión de Estudiantes (CRUD Completo)**

El sistema debe implementar todas las operaciones básicas sobre la tabla `estudiantes`.

* **C**reate (Crear/Registrar nuevo estudiante).
* **R**ead (Consultar/Listar todos los estudiantes y búsqueda por `codigo`).
* **U**pdate (Modificar datos de un estudiante existente).
* **D**elete (Eliminar un registro de estudiante).

### 2. **Gestión de Sesiones de Computadora (Flujo Principal)**

El flujo de trabajo se basa en la política de que **los usuarios (staff/admin)** inician sesión en el sistema para gestionar las sesiones que los **estudiantes** realizan en las computadoras.

| Flujo | Acción Requerida | Tablas Involucradas | Requisito Crucial |
| :--- | :--- | :--- | :--- |
| **Inicio de Sesión (Staff)** | Autenticar al personal de la biblioteca. | `usuarios` | El `password` debe ser verificado con un mecanismo de *hashing* seguro. |
| **Inicio de Sesión (Estudiante en PC)** | Registrar el inicio de uso de una PC por un estudiante. | `sesiones`, `computadoras` | 1. Insertar nuevo registro en `sesiones`. 2. **Actualizar `computadoras.estado` a 'ocupada'.** |
| **Fin de Sesión** | Registrar el término del uso de la PC. | `sesiones`, `computadoras` | 1. Actualizar el registro de `sesiones` estableciendo `fechaHoraFin`. 2. **Actualizar `computadoras.estado` a 'disponible'.** |
| **Consulta** | Listar todas las sesiones actualmente activas. | `sesiones` | Seleccionar registros donde `fechaHoraFin` es `NULL`. |

---
