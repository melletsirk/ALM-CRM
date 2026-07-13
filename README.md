# ALM Logistic CRM - MVP

## Descripción

ALM Logistic CRM es un Producto Mínimo Viable (MVP) desarrollado para **ALM
Logistic Group SAC**, una empresa Freight Forwarder dedicada a la gestión de
operaciones de comercio exterior.

El sistema centraliza el proceso comercial y operativo en una sola plataforma,
permitiendo administrar prospectos, clientes, cotizaciones, operaciones
logísticas, documentos y facturación.

Este proyecto tiene fines académicos y busca demostrar un flujo de negocio
completo mediante una aplicación web funcional.

---

# Objetivos

El sistema debe permitir:

- Gestionar Leads (prospectos).
- Convertir Leads en Clientes.
- Gestionar Clientes.
- Crear y administrar Cotizaciones.
- Convertir Cotizaciones aprobadas en Operaciones.
- Gestionar documentos asociados a cada Operación.
- Registrar la Facturación.
- Mostrar un Dashboard con indicadores generales.

---

# Alcance

Este proyecto corresponde a un **Producto Mínimo Viable (MVP)**.

Su propósito es demostrar el flujo principal del negocio, no reemplazar
completamente un CRM comercial ni un sistema ERP.

El desarrollo prioriza:

- Simplicidad.
- Funcionalidad.
- Claridad del flujo.
- Código mantenible.

---

# Stack Tecnológico

## Backend

- Laravel 12

## Frontend

- Vue 3
- Tailwind CSS
- Vite

## Base de Datos

- PostgreSQL

---

# Flujo Principal

```text
Lead
   ↓
Cliente
   ↓
Cotización
   ↓
Operación
   ↓
Documentos
   ↓
Facturación
```

---

# Documentación

La documentación del proyecto se encuentra distribuida en los siguientes
archivos:

| Archivo         | Descripción                                             |
| --------------- | ------------------------------------------------------- |
| PROJECT_SPEC.md | Requisitos funcionales del sistema.                     |
| DATABASE.md     | Modelo lógico de datos y relaciones.                    |
| TASKS.md        | Plan de implementación por fases.                       |
| AGENT.md        | Reglas que debe seguir el agente durante el desarrollo. |

---

# Objetivo del Desarrollo

Construir un CRM sencillo, funcional y coherente con los procesos de una empresa
Freight Forwarder, priorizando la calidad del flujo de negocio antes que la
cantidad de funcionalidades.
