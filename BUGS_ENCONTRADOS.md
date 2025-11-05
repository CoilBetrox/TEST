# BUGS ENCONTRADOS - PRUEBA TÉCNICA
## DOMAIN LAYER

Bug 1: Falso Value Object - Enum Abuse
Ubicación: src/Modules/Booking/Domain/ValueObjects/ReservationStatus.php
Severidad: ALTA
Descripción: ReservationStatus implementado como enum en lugar de Value Object real
Causa Raíz:

-Los enums no permiten estado adicional
-No son verdaderamente inmutables (son singletons)
-Limitación en comportamiento complejo de negocio
-Violación de encapsulación (acceso directo a .value)

Solución: Convertir a clase Value Object con factory methods y estado encapsulado
Impacto: Alto - Violación de principios fundamentales de DDD


Bug 2: Value Object Mutable - ReservationPeriod
Ubicación: src/Modules/Booking/Domain/ValueObjects/ReservationPeriod.php
Severidad: ALTA
Descripción:

-Propiedades públicas que permiten mutación externa
-Método extend() muta el objeto actual en lugar de crear nueva instancia
-Falta validación completa de reglas de negocio
Causa Raíz: Mal entendimiento de inmutabilidad en Value Objects
Solución:

-Hacer propiedades privadas con getters
-Métodos de modificación devuelven nuevas instancias
-Agregar validación completa
Impacto: Alto - Violación fundamental de DDD


Bug 3: Duplicación de Eventos Domain
Ubicación: src/Modules/Booking/Domain/Entities/Reservation.php:25-35
Severidad: MEDIA
Descripción: El evento ReservationCreated se publica dos veces usando diferentes mecanismos
Causa Raíz: Uso simultáneo de event() helper y DomainEventPublisher
Solución: Usar únicamente DomainEventPublisher para mantener consistencia
Impacto: Medio - Duplicación de lógica y posible procesamiento múltiple


Bug 4: Repository Interface Incompleto
Ubicación: src/Modules/Booking/Domain/Repositories/ReservationRepositoryInterface.php
Severidad: MEDIA
Descripción: Interface con solo método save(), falta funcionalidad esencial para operaciones de negocio
Causa Raíz: Diseño incompleto del contrato del repository
Solución: Agregar findById, findByUserId, updateStatus, hasOverlappingReservation
Impacto: Medio - Limita las operaciones de negocio y obliga a workarounds


Bug 5: Validación Insuficiente en Value Object
Ubicación: src/Modules/Booking/Domain/ValueObjects/ReservationPeriod.php:12-14
Severidad: MEDIA
Descripción: Validación solo verifica orden temporal, falta:

-Validación contra fechas pasadas
-Límites de duración máxima
-Horarios de negocio
Causa Raíz: Validación de dominio incompleta
Solución: Implementar validación comprehensiva en constructor
Impacto: Medio - Posibles datos inválidos en dominio


Bug 6: DomainEventPublisher Duplica Eventos
Ubicación: src/Modules/Shared/Domain/Events/DomainEventPublisher.php:11
Severidad: MEDIA
Descripción: El publisher llama a event() causando duplicación con el event() helper
Causa Raíz: Mecanismo duplicado de publicación de eventos
Solución: Remover la línea event($event) del DomainEventPublisher
Impacto: Medio - Duplicación de eventos


Bug 7: Constructor Público en Value Objects
Ubicación: src/Modules/Booking/Domain/ValueObjects/ReservationPeriod.php:9
Severidad: MEDIA
Descripción: Constructor público permite creación sin validación de factory methods
Causa Raíz: Falta de encapsulación en creación de Value Objects
Solución: Constructor privado + métodos factory estáticos con validación
Impacto: Medio - Permite creación de objetos inválidos


Bug 8: Money Value Object Muy Simple
Ubicación: src/Modules/Shared/Domain/ValueObjects/Money.php
Severidad: MEDIA
Descripción: Falta currency, operaciones aritméticas, validación de montos negativos
Causa Raíz: Implementación mínima sin comportamiento completo de Value Object
Solución: Implementar Money completo con currency, operaciones y validación
Impacto: Medio - Limitaciones en cálculos financieros


## APPLICATION LAYER

Bug 9: Lógica de Precio Hardcodeada en Use Case
Ubicación: src/Modules/Booking/Application/UseCases/CreateReservationUseCase.php:25
Severidad: ALTA
Descripción: Precio fijo de 100.0 sin cálculo basado en reglas de negocio
Causa Raíz: Falta de servicio de pricing en el dominio
Solución: Implementar PricingService con cálculo basado en duración y tarifas
Impacto: Alto - Reglas de negocio incorrectas y no escalables


Bug 10: Falta Validación de Disponibilidad
Ubicación: src/Modules/Booking/Application/UseCases/CreateReservationUseCase.php:19-35
Severidad: ALTA
Descripción: No se valida si el espacio está disponible antes de crear reserva
Causa Raíz: Missing availability check en el flujo de creación
Solución: Agregar AvailabilityService para validar conflictos de horarios
Impacto: Alto - Posibles reservas superpuestas y data corrupta


Bug 11: Manejo de Excepciones Insuficiente
Ubicación: src/Modules/Booking/Application/UseCases/CreateReservationUseCase.php
Severidad: MEDIA
Descripción: No se manejan excepciones de dominio (InvalidArgumentException, etc.)
Causa Raíz: Falta de try-catch para excepciones específicas de negocio
Solución: Implementar manejo específico de excepciones de dominio
Impacto: Medio - Experiencia de usuario pobre y errores no controlados


Bug 12: Acoplamiento con Implementación de IDs
Ubicación: src/Modules/Booking/Application/UseCases/CreateReservationUseCase.php:22-24
Severidad: MEDIA
Descripción: Asume que los IDs son UUIDs y usan fromString()
Causa Raíz: Use Case conoce detalles de implementación de Value Objects
Solución: El Command debería pasar Value Objects, no strings
Impacto: Medio - Acoplamiento innecesario entre capas


Bug 13: Falta Validación en Command
Ubicación: src/Modules/Booking/Application/Commands/CreateReservationCommand.php:7-12
Severidad: MEDIA
Descripción: Command acepta datos sin validación básica de formato
Causa Raíz: Constructor permite cualquier string como ID sin validar formato
Solución: Agregar factory method con validación de UUID y fechas
Impacto: Medio - Posible data inválida en Application Layer


Bug 14: Constructor Privado sin Actualizar Controller
Ubicación: src/Modules/Booking/Application/Commands/CreateReservationCommand.php
Severidad: MEDIA
Descripción: Constructor hecho privado pero Controller no actualizado para usar factory method
Causa Raíz: Refactor incompleto - cambio en Domain sin actualizar Application
Solución: Actualizar Controller para usar CreateReservationCommand::create()
Impacto: Medio - Breaking change no propagado


## INFRASTRUCTURE LAYER

Bug 15: Violación de Encapsulación en Repository
Ubicación: src/Modules/Booking/Infrastructure/Repositories/EloquentReservationRepository.php:18-20
Severidad: ALTA
Descripción: Acceso directo a propiedades de Value Objects desde Infrastructure
Causa Raíz:

-Repository accede a ->startTime, ->endTime (propiedades)
-Repository accede a ->value (propiedad del enum)
-Violación del principio "Tell, Don't Ask"
Solución:

-Value Objects deben proveer métodos getter: start(), end(), value()
-Repository debe usar métodos, no propiedades
Impacto: Alto - Infrastructure conoce detalles internos de Domain


Bug 16: Modelo No Refleja Estado del Domain
Ubicación: src/Modules/Booking/Infrastructure/Models/ReservationModel.php
Severidad: MEDIA
Descripción: Casts de fechas podrían no coincidir con Domain, falta relaciones
Causa Raíz: Modelo Eloquent incompleto sin reflejar completamente el agregado
Solución: Asegurar consistencia entre modelos y entidades, agregar relaciones
Impacto: Medio - Posible inconsistencia de datos


Bug 17: N+1 Query en Controller
Ubicación: app/Http/Controllers/ReservationController.php:20
Severidad: ALTA
Descripción: Consulta N+1 al cargar nombre del espacio para cada reserva
Causa Raíz: Uso de SpaceModel::find() dentro de loop sin eager loading
Solución: Usar with('space') en la query principal
Impacto: Alto - Problema de performance en listados grandes


## FRONTEND LAYER

Bug 18: User ID Hardcodeado
Ubicación: resources/js/Pages/Reservations/Create.vue:87
Severidad: MEDIA
Descripción: User ID hardcodeado como 'test-user-123' sin sistema de autenticación
Causa Raíz: Falta de implementación de autenticación
Solución: Implementar autenticación o generar UUIDs válidos en backend
Impacto: Medio - Data inconsistente y problema de seguridad


Bug 19: User ID con Formato Inválido
Ubicación: resources/js/Pages/Reservations/Create.vue:87
Severidad: ALTA
Descripción: User ID hardcodeado como 'test-user-123' que no cumple formato UUID
Causa Raíz: Falta de validación en frontend y formato incorrecto
Solución: Generar UUID válido en backend cuando no se provee user_id
Impacto: Alto - Impide creación de reservas


Bug 20: Falta Manejo de Errores del Backend
Ubicación: resources/js/Pages/Reservations/Create.vue
Severidad: MEDIA
Descripción: No se manejan errores del backend en callback onError
Causa Raíz: Implementación incompleta del flujo de errores
Solución: Agregar manejo de errores específicos en onError
Impacto: Medio - Mala experiencia de usuario con errores silenciosos


Bug 21: Validación Insuficiente en Frontend
Ubicación: resources/js/Pages/Reservations/Create.vue
Severidad: MEDIA
Descripción:

-No se valida que end_time > start_time
-No se validan fechas futuras
-Faltan placeholders y valores por defecto
Causa Raíz: Validación solo en backend causa mala experiencia de usuario
Solución:

-Agregar validación de fechas en frontend
-Establecer fechas por defecto
-Agregar atributos min en inputs
Impacto: Medio - Mala experiencia de usuario


Bug 22: Falta Validación de Fechas en Frontend
Ubicación: resources/js/Pages/Reservations/Create.vue
Severidad: MEDIA
Descripción:

-No se valida que las fechas sean futuras en el frontend
-No hay guía para el usuario sobre el formato requerido
-Faltan placeholders y valores por defecto
Causa Raíz: Validación solo en backend causa round-trips innecesarios
Solución:

-Agregar validación de fechas futuras en frontend
-Establecer fechas por defecto
-Agregar atributos min en inputs
-Mostrar mensajes de ayuda
Impacto: Medio - Mala experiencia de usuario con errores evitables



## Principales Áreas de Mejora:

-Inmutabilidad y encapsulación en Value Objects
-Validación comprehensiva en todas las capas
-Separación correcta entre Domain e Infrastructure
-Manejo robusto de errores end-to-end
-Experiencia de usuario con validación en frontend

## Recomendaciones:

-Priorizar corrección de bugs de Domain Layer primero
-Implementar tests para validar correcciones
-Establecer code review para prevenir regresiones