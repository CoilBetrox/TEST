# 🐛 Prueba Técnica - Debugging Challenge

## 📋 Contexto

Sistema de reservas de coworking implementado con:
- **Backend:** Laravel 10 + PHP 8.1
- **Arquitectura:** Hexagonal parcial, DDD, CQRS selectivo, Event-Driven
- **Frontend:** Vue 3 + Inertia.js + Tailwind CSS

El sistema contiene **bugs deliberados** de arquitectura y diseño.

---

## 🎯 Objetivo

Analizar el código, identificar bugs arquitectónicos y de diseño, y proponer soluciones.

**Tiempo:** 12-48 horas  
**Bugs esperados:** Identificar mínimo 15-19 problemas

---

## 🔍 Áreas a Revisar

### Backend
- **Domain Layer:** Value Objects, Entities, Events
- **Application Layer:** Use Cases, Commands
- **Infrastructure:** Repositories, Models, Migrations

### Frontend
- **Componentes Vue:** Validación, Estado, Performance
- **Integración Inertia:** Props, Requests, Manejo de errores

### Arquitectura
- **DDD:** Inmutabilidad, Encapsulación, Domain Events
- **Hexagonal:** Separación de capas, Dependency Inversion
- **Performance:** N+1 queries, Índices, Optimizaciones

---

## 📝 Qué Buscar

### Violaciones de DDD
- ¿Value Objects son inmutables?
- ¿Entities exponen lógica de negocio?
- ¿Eventos están bien manejados?

### Problemas de Arquitectura
- ¿Dependencias correctas entre capas?
- ¿Repositories abstraen infraestructura?
- ¿Use Cases están completos?

### Issues de Performance
- ¿Queries optimizadas?
- ¿Índices en BD?
- ¿Memoization en frontend?

### Validación y Seguridad
- ¿Validación server-side?
- ¿Manejo de errores?
- ¿Race conditions?

---

## 📤 Entregables

1. **BUGS_ENCONTRADOS.md** con:
   - Descripción de cada bug
   - Ubicación (archivo + líneas)
   - Causa raíz
   - Solución propuesta

2. **Pull Request** con correcciones implementadas

3. **Tests** que validen las correcciones

---

## 🎯 Evaluación

Se evaluará:
- **Cantidad de bugs encontrados** (50%)
- **Calidad de las soluciones** (30%)
- **Tests implementados** (15%)
- **Documentación** (5%)

**Calificación mínima para aprobar:** 15 bugs correctamente identificados y corregidos

---

## 💡 Hints Generales

- Revisa todos los archivos en `src/Modules/`
- Analiza el flujo completo de crear una reservación
- Verifica principios SOLID y DDD
- Busca code smells comunes
- Prueba la aplicación en el navegador

---

¡Buena suerte! 🚀