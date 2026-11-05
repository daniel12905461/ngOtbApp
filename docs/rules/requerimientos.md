# Requerimientos — Sistema de Gestión de OTB

## 1. General

- **Backend:** Laravel (API REST).
- **Frontend:** Flutter (aplicación Android y web).
- **Base de datos:** MySQL.
- **Autenticación:** Laravel Passport (OAuth2).

## 2. Módulos

> Cada tabla de la base de datos tiene su propio modelo y su propio módulo. Algunos
> módulos solo almacenan datos; otros concentran reglas y operaciones.

### 2.1 Persona — `personas`

Datos personales de cualquier persona, sea o no socio.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| nombres | VARCHAR(255) | obligatorio |
| apellido_paterno | VARCHAR(255) | obligatorio |
| apellido_materno | VARCHAR(255) | opcional |
| ci | VARCHAR(255) | único |
| fecha_nacimiento | DATE | opcional |
| sexo | VARCHAR(255) | opcional |
| fotografia | VARCHAR(255) | opcional |
| celular | VARCHAR(255) | opcional |
| correo | VARCHAR(255) | opcional |
| direccion | VARCHAR(255) | opcional |
| barrio_zona | VARCHAR(255) | opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** tiene un `Socio` (opcional) y un `User` (opcional).

**Reglas**

- El CI es único.

**Operaciones**

1. Registrar persona (socio o no).
2. Editar datos personales.
3. Buscar por CI, nombre o apellido.
4. Actualizar fotografía.

### 2.2 Socio — `socios`

Pertenencia de una persona a la OTB.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| persona_id | BIGINT UNSIGNED | FK → personas, único |
| numero_socio | VARCHAR(255) | único |
| fecha_ingreso | DATE | obligatorio |
| fecha_baja | DATE | opcional |
| motivo_baja | TEXT | opcional |
| estado | BOOLEAN | activo/inactivo |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Persona`; tiene muchas `AccionTitularidad`.

**Reglas**

- Una persona solo puede tener un registro de socio.
- El número de socio es único.

**Operaciones**

1. Registrar socio (alta) validando CI y número de socio únicos.
2. Editar los datos del socio.
3. Consultar ficha del socio.
4. Listar y buscar por CI, nombre, número de socio o estado.
5. Dar de baja indicando fecha y motivo.
6. Reactivar un socio inactivo.
7. Ver historial de cambios del socio.

### 2.3 AccionAgua — `acciones_agua`

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| tarifa_agua_id | BIGINT UNSIGNED | FK → tarifas_agua, opcional |
| estado | BOOLEAN | activa/inactiva |
| observaciones | TEXT | opcional |
| created_at / updated_at | TIMESTAMP | |

La acción se identifica internamente por su ID (no tiene código ni número).

**Relaciones:** tiene muchas `AccionTitularidad`, muchos `Medidor` y muchos
`CargoAgua`; pertenece opcionalmente a una `TarifaAgua`.

**Reglas**

- Un socio puede tener una sola acción de agua.
- Una acción solo puede tener un titular vigente.

**Operaciones**

1. Registrar acción de agua.
2. Editar datos de la acción (estado, observaciones).
3. Consultar ficha de la acción: titular, medidor vigente e historial.
4. Listar y buscar por socio, estado o número de medidor.
5. Activar/desactivar la acción.

### 2.4 AccionTitularidad — `acciones_titularidades`

Historial de dueños de una acción de agua.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| accion_id | BIGINT UNSIGNED | FK → acciones_agua |
| socio_id | BIGINT UNSIGNED | FK → socios |
| fecha_inicio | DATE | obligatorio |
| fecha_fin | DATE | nulo = titular vigente |
| motivo | TEXT | opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `AccionAgua` y a `Socio`.

**Reglas**

- El titular vigente es el registro con `fecha_fin = null`.
- No puede haber dos titularidades vigentes para la misma acción.
- No puede haber dos titularidades vigentes para el mismo socio.
- No se permite transferir mientras el socio anterior tenga deudas pendientes.

**Operaciones**

1. Registrar la titularidad inicial de una acción.
2. Transferir la titularidad a otro socio.
3. Cerrar la titularidad actual con fecha de fin.
4. Ver historial de titularidad.

### 2.5 Medidor — `medidores`

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| accion_id | BIGINT UNSIGNED | FK → acciones_agua |
| numero_medidor | VARCHAR(255) | único |
| fecha_instalacion | DATE | obligatorio |
| fecha_retiro | DATE | nulo = medidor vigente |
| motivo_cambio | TEXT | opcional |
| estado | BOOLEAN | activo/inactivo |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `AccionAgua`.

**Reglas**

- El medidor vigente es el registro con `fecha_retiro = null`.
- No puede haber dos medidores vigentes para la misma acción.
- Se conserva el historial cuando el medidor se cambia por daño, reemplazo u otro
  motivo.

**Operaciones**

1. Registrar medidor y asignarlo a una acción de agua.
2. Cambiar el medidor de una acción (retirar el anterior y registrar el nuevo con
   fecha y motivo).
3. Consultar medidor e historial de cambios.
4. Listar y buscar por número, acción o estado.
5. Activar/desactivar medidor.
6. Ver historial de medidores de una acción.

### 2.6 Gestion — `gestiones`

Periodo organizativo y contable de la OTB.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| nombre | VARCHAR(255) | obligatorio |
| fecha_inicio | DATE | obligatorio |
| fecha_fin | DATE | obligatorio |
| estado | BOOLEAN | activa/inactiva |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** tiene muchas `AsignacionCargo`.

**Reglas**

- Solo puede existir una gestión activa a la vez.
- La duración es variable; normalmente un año.
- Los cambios de directiva a mitad de gestión no modifican la gestión, se
  registran en el historial de cargos.
- Se conserva el historial de gestiones.

**Operaciones**

1. Registrar gestión.
2. Editar datos de la gestión.
3. Activar/desactivar gestión (solo una activa).
4. Listar y consultar gestiones.
5. Ver historial de gestiones.

### 2.7 User — `users`

Cuenta de acceso al sistema, vinculada a una persona. Puede ser socio o no.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| persona_id | BIGINT UNSIGNED | FK → personas, único |
| email | VARCHAR(255) | único |
| password | VARCHAR(255) | obligatorio |
| estado | BOOLEAN | activo/inactivo |
| ultimo_acceso | TIMESTAMP | opcional |
| remember_token | VARCHAR(100) | opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Persona`; tiene muchos `Rol` (N:M).

**Reglas**

- La cuenta se vincula a una persona.
- El correo es único.
- Un usuario puede tener uno o varios roles.

**Operaciones**

1. Iniciar sesión y cerrar sesión (OAuth2).
2. Crear usuario para una persona.
3. Editar datos del usuario.
4. Activar/desactivar usuario.
5. Cambiar/restablecer contraseña.
6. Listar y buscar usuarios.
7. Registrar último acceso.

### 2.8 Rol — `roles`

Conjunto de permisos del sistema. Es independiente del cargo.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| nombre | VARCHAR(255) | único |
| descripcion | TEXT | opcional |
| estado | BOOLEAN | activo/inactivo |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** tiene muchos `User` (N:M); tiene muchos `Permiso` (N:M).

**Catálogo de roles**

| Rol | Descripción |
| --- | --- |
| Administrador | Acceso total al sistema |
| Presidente | Dirección y supervisión general |
| Secretario | Gestión administrativa |
| Tesorero | Gestión económica |
| Secretario de Hacienda | Apoyo y consulta económica |
| Lector de medidores | Registro y consulta de medidores |
| Vocal | Consulta general |
| Socio | Acceso personal |

**Permisos por rol (resumen)**

| Rol | Permisos |
| --- | --- |
| Administrador | Todos |
| Presidente | Consulta general; gestión de socios, acciones y cargos; autoriza anulación de deudas |
| Secretario | Gestión de personas, socios, reuniones, asistencias y cargos |
| Tesorero | Gestión de multas, pagos, ingresos/egresos y reportes |
| Secretario de Hacienda | Consulta de multas, pagos, movimientos y reportes (solo lectura) |
| Lector de medidores | Registro y consulta de medidores |
| Vocal | Solo lectura de los módulos |
| Socio | Solo consulta de sus datos y estado de multas |

**Reglas**

- El nombre del rol es único.
- Los permisos se asignan mediante `rol_permiso`.

**Operaciones**

1. Registrar rol.
2. Editar rol.
3. Activar/desactivar rol.
4. Listar roles.
5. Asignar/quitar permisos al rol.

### 2.9 Permiso — `permisos`

Catálogo de permisos del sistema.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| nombre | VARCHAR(255) | único (ej. `socios.crear`) |
| descripcion | TEXT | opcional |
| modulo | VARCHAR(255) | obligatorio |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** tiene muchos `Rol` (N:M).

**Reglas**

- El nombre del permiso es único.
- Los permisos se agrupan por módulo.

**Operaciones**

1. Listar permisos.
2. Consultar permisos por módulo.
3. Registrar/editar permisos (solo administrador).

### 2.10 rol_permiso — `rol_permiso`

Relación entre roles y permisos.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| rol_id | BIGINT UNSIGNED | FK → roles |
| permiso_id | BIGINT UNSIGNED | FK → permisos |
| created_at / updated_at | TIMESTAMP | |

**Reglas**

- Un rol no puede tener dos veces el mismo permiso.

**Operaciones**

1. Asignar un permiso a un rol.
2. Quitar un permiso a un rol.
3. Consultar los permisos de un rol.

### 2.11 rol_user — `rol_user`

Relación entre usuarios y roles.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| user_id | BIGINT UNSIGNED | FK → users |
| rol_id | BIGINT UNSIGNED | FK → roles |
| created_at / updated_at | TIMESTAMP | |

**Reglas**

- Un usuario no puede tener dos veces el mismo rol.

**Operaciones**

1. Asignar un rol a un usuario.
2. Quitar un rol a un usuario.
3. Consultar los roles de un usuario.

### 2.12 Cargo — `cargos`

Puesto dentro de la OTB (Presidente, Secretario, Tesorero, Secretario de Hacienda,
Lector de medidores, Vocal, etc.).

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| nombre | VARCHAR(255) | único |
| descripcion | TEXT | opcional |
| estado | BOOLEAN | activo/inactivo |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** tiene muchas `AsignacionCargo`.

**Reglas**

- El nombre del cargo es único.

**Operaciones**

1. Registrar cargo.
2. Editar cargo.
3. Activar/desactivar cargo.
4. Listar cargos.

### 2.13 AsignacionCargo — `asignacion_cargos`

Asignación de un cargo a una persona dentro de una gestión.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| persona_id | BIGINT UNSIGNED | FK → personas |
| cargo_id | BIGINT UNSIGNED | FK → cargos |
| gestion_id | BIGINT UNSIGNED | FK → gestiones |
| fecha_inicio | DATE | obligatorio |
| fecha_fin | DATE | nulo = cargo vigente |
| estado | BOOLEAN | activo/inactivo |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Persona`, `Cargo` y `Gestion`.

**Reglas**

- Una persona solo puede tener un cargo vigente a la vez.
- Todos los cargos tendrán acceso al sistema.
- Los socios también tendrán acceso para consultar el estado de sus multas.
- Si cambia la directiva a mitad de gestión, se cierra la asignación anterior con
  fecha de fin y se crea la nueva.
- Cargo y rol son independientes.

**Operaciones**

1. Asignar un cargo a una persona en una gestión.
2. Cambiar o cesar un cargo, cerrando la asignación con fecha de fin.
3. Listar asignaciones.
4. Consultar el historial de cargos por gestión.

### 2.14 TipoActividad — `tipos_actividad`

Catálogo de tipos de actividad de la OTB.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| nombre | VARCHAR(255) | único |
| descripcion | TEXT | opcional |
| requiere_control | BOOLEAN | si usa controles de asistencia |
| aplica_multa | BOOLEAN | si genera multas |
| estado | BOOLEAN | activo/inactivo |
| created_at / updated_at | TIMESTAMP | |

**Catálogo de tipos**

| Tipo de actividad | ¿Control de asistencia? | ¿Aplica multa? |
| --- | --- | --- |
| Reunión ordinaria | Sí | Sí |
| Reunión extraordinaria | Sí | Sí |
| Asamblea | Sí | Sí |
| Marcha | Sí | Sí |
| Trabajo comunal | Sí | Sí |
| Actividad cultural | No | No |
| Taller / capacitación | No | No |

**Relaciones:** tiene muchas `Actividad`.

**Reglas**

- El nombre del tipo es único.
- El tipo define si la actividad requiere controles de asistencia y si aplica multa.

**Operaciones**

1. Registrar tipo de actividad.
2. Editar tipo.
3. Activar/desactivar tipo.
4. Listar tipos.

### 2.15 Actividad — `actividades`

Cualquier actividad de la OTB: reunión, marcha, trabajo comunal, etc.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| gestion_id | BIGINT UNSIGNED | FK → gestiones |
| tipo_actividad_id | BIGINT UNSIGNED | FK → tipos_actividad |
| configuracion_actividad_id | BIGINT UNSIGNED | FK → configuraciones_actividad, opcional |
| titulo | VARCHAR(255) | obligatorio |
| fecha | DATE | obligatorio |
| hora_inicio | TIME | obligatorio |
| hora_fin | TIME | opcional |
| lugar | VARCHAR(255) | opcional |
| estado | VARCHAR(255) | programada, en curso, finalizada, cancelada |
| observaciones | TEXT | opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Gestion`, `TipoActividad` y `ConfiguracionActividad`;
tiene muchos `ActividadControl` y muchas `Asistencia`.

**Reglas**

- Toda actividad pertenece a una gestión.
- Solo las actividades que requieren control de asistencia usan configuración y
  controles.
- Al cancelar una actividad no se generan multas.

**Operaciones**

1. Registrar actividad.
2. Editar datos de la actividad.
3. Cambiar estado (programada, en curso, finalizada, cancelada).
4. Listar y buscar por gestión, tipo, fecha o estado.
5. Consultar detalle con controles y asistencias.
6. Cancelar actividad.

### 2.16 ConfiguracionActividad — `configuraciones_actividad`

Configuración reutilizable para el control de asistencia y las multas.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| nombre | VARCHAR(255) | único |
| cantidad_controles | INT UNSIGNED | obligatorio |
| tiempo_tolerancia | INT UNSIGNED | minutos |
| multa_retraso | DECIMAL(10,2) | obligatorio |
| tiempo_tolerancia_retraso | INT UNSIGNED | minutos |
| multa_inasistencia | DECIMAL(10,2) | obligatorio |
| estado | BOOLEAN | activo/inactivo |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** tiene muchas `Actividad`.

**Reglas**

- El nombre de la configuración es único.
- La cantidad de controles debe ser mayor a cero.
- Los montos de multa no pueden ser negativos.

**Operaciones**

1. Registrar configuración.
2. Editar configuración.
3. Activar/desactivar configuración.
4. Listar configuraciones.

### 2.17 ActividadControl — `actividad_controles`

Puntos de control de asistencia dentro de una actividad.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| actividad_id | BIGINT UNSIGNED | FK → actividades |
| numero_control | INT UNSIGNED | obligatorio |
| fecha_hora | DATETIME | obligatorio |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Actividad`; tiene muchas `Asistencia`.

**Reglas**

- No puede existir dos controles con el mismo número en una actividad.
- La cantidad de controles respeta la configuración de la actividad.

**Operaciones**

1. Registrar/abrir un control de asistencia.
2. Editar control.
3. Listar controles de una actividad.
4. Consultar asistencias del control.

### 2.18 Asistencia — `asistencias`

Registro de asistencia de un socio en un control de actividad.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| actividad_control_id | BIGINT UNSIGNED | FK → actividad_controles |
| socio_id | BIGINT UNSIGNED | FK → socios |
| estado | VARCHAR(255) | presente, retraso, ausente, justificado |
| fecha_hora | DATETIME | opcional |
| minutos_retraso | INT UNSIGNED | default 0 |
| observacion | TEXT | opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `ActividadControl` y a `Socio`.

**Reglas**

- No puede existir más de una asistencia por socio y control.
- Los minutos de retraso se calculan según la hora del control y la tolerancia.
- El estado "justificado" no genera multa.

**Operaciones**

1. Registrar asistencia de un socio en un control.
2. Registrar estado (presente, retraso, ausente, justificado).
3. Calcular minutos de retraso.
4. Registrar observación.
5. Consultar asistencias por actividad, control o socio.
6. Marcar inasistencia.

### 2.19 TipoMulta — `tipos_multa`

Catálogo de tipos de multa.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| nombre | VARCHAR(255) | único |
| descripcion | TEXT | opcional |
| genera_automatico | BOOLEAN | si la genera el sistema |
| estado | BOOLEAN | activo/inactivo |
| created_at / updated_at | TIMESTAMP | |

**Catálogo inicial**

| Tipo de multa | ¿Generación automática? |
| --- | --- |
| Retraso | Sí |
| Inasistencia | Sí |
| Retraso en pago de agua | No |
| Retraso en aporte/cuota | No |
| Otra | No |

> Pueden agregarse más tipos.

**Relaciones:** tiene muchas `Multa`.

**Reglas**

- El nombre del tipo es único.
- Los tipos automáticos se generan desde la asistencia.
- Los tipos manuales los registra el tesorero.

**Operaciones**

1. Registrar tipo de multa.
2. Editar tipo de multa.
3. Activar/desactivar tipo.
4. Listar tipos.

### 2.20 Multa — `multas`

Deuda de un socio. Puede generarse automáticamente desde la asistencia o
registrarse manualmente.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| socio_id | BIGINT UNSIGNED | FK → socios |
| accion_id | BIGINT UNSIGNED | FK → acciones_agua, opcional |
| gestion_id | BIGINT UNSIGNED | FK → gestiones |
| tipo_multa_id | BIGINT UNSIGNED | FK → tipos_multa |
| actividad_id | BIGINT UNSIGNED | FK → actividades, opcional |
| monto | DECIMAL(10,2) | obligatorio |
| fecha | DATE | obligatorio |
| estado | VARCHAR(255) | pendiente, parcial, pagada, anulada |
| observacion | TEXT | opcional |
| motivo_anulacion | TEXT | opcional |
| fecha_anulacion | DATE | opcional |
| anulada_por | BIGINT UNSIGNED | FK → users, opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Socio`, `AccionAgua` (opcional), `Gestion`,
`TipoMulta` y `Actividad` (opcional); tiene muchos `MultaDetalle`.

**Reglas**

- Las multas por retraso e inasistencia se generan automáticamente.
- Las multas por retraso en pago de agua, cuotas y otras se registran
  manualmente.
- La inasistencia significa faltar a toda la actividad.
- La acción de agua solo se registra en multas del servicio de agua; las multas
  por asistencia no llevan acción.
- No puede haber dos multas automáticas del mismo tipo para el mismo socio y
  actividad.
- Una multa pagada o anulada no se puede editar.
- Una multa pasa a `parcial` cuando recibe un pago menor a su monto, y a `pagada`
  cuando su saldo llega a cero.
- La anulación requiere justificación y autorización de un administrador
  (RN-003).

**Operaciones**

1. Generar automáticamente las multas por retraso e inasistencia.
2. Registrar multa manual.
3. Editar multa pendiente.
4. Anular multa con justificación y autorización.
5. Consultar multas por socio, gestión, tipo o estado.
6. Consultar el detalle y el saldo de una multa.
7. Listar y buscar multas.
8. Ver el saldo pendiente por socio.

### 2.21 MultaDetalle — `multa_detalles`

Desglose de una multa por los controles donde hubo retraso.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| multa_id | BIGINT UNSIGNED | FK → multas |
| actividad_control_id | BIGINT UNSIGNED | FK → actividad_controles, opcional |
| minutos_retraso | INT UNSIGNED | default 0 |
| monto | DECIMAL(10,2) | obligatorio |
| observacion | TEXT | opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Multa` y a `ActividadControl` (opcional).

**Reglas**

- Desglosa los controles donde el socio tuvo retraso.
- Solo aplica a multas por retraso.
- La suma de los detalles debe coincidir con el monto de la multa.

**Operaciones**

1. Agregar un detalle a la multa.
2. Consultar los detalles de una multa.
3. Recalcular el monto total de la multa.

### 2.22 Pago — `pagos`

Cabecera del pago realizado por un socio. Puede mezclar conceptos.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| socio_id | BIGINT UNSIGNED | FK → socios |
| gestion_id | BIGINT UNSIGNED | FK → gestiones |
| fecha | DATE | obligatorio |
| monto_total | DECIMAL(10,2) | obligatorio |
| metodo_pago | VARCHAR(255) | efectivo / QR |
| numero_comprobante | VARCHAR(255) | único, generado por el sistema |
| estado | VARCHAR(255) | registrado, anulado |
| observacion | TEXT | opcional |
| motivo_anulacion | TEXT | opcional |
| fecha_anulacion | DATE | opcional |
| anulado_por | BIGINT UNSIGNED | FK → users, opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Socio` y a `Gestion`; tiene muchos `PagoDetalle`.

**Reglas**

- El comprobante es obligatorio y lo genera el sistema.
- Los métodos de pago son efectivo y QR.
- Un pago puede cubrir varias multas y mezclar conceptos.
- La suma de los detalles debe coincidir con el monto total del pago.
- Se permite pago parcial de una multa.
- La anulación de un pago revierte las aplicaciones y recalcula el estado de las
  multas.
- Al registrar un pago se genera automáticamente su ingreso (RN-004).
- La anulación de un pago anula su ingreso asociado.

**Operaciones**

1. Registrar pago con uno o varios conceptos.
2. Aplicar el pago a una o varias multas.
3. Registrar pago de agua o cuota.
4. Generar el número de comprobante.
5. Generar automáticamente el ingreso del pago.
6. Anular pago con justificación (anula su ingreso).
7. Consultar pagos por socio, gestión, fecha, método o estado.
8. Consultar el comprobante de un pago.
9. Ver el saldo pendiente del socio.

### 2.23 PagoDetalle — `pago_detalles`

Desglose de los conceptos que cubre un pago.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| pago_id | BIGINT UNSIGNED | FK → pagos |
| tipo | VARCHAR(255) | multa, agua, cuota, otro |
| multa_id | BIGINT UNSIGNED | FK → multas, opcional |
| cargo_agua_id | BIGINT UNSIGNED | FK → cargos_agua, opcional |
| accion_id | BIGINT UNSIGNED | FK → acciones_agua, opcional |
| periodo | VARCHAR(255) | opcional (ej. "2026-10") |
| concepto | VARCHAR(255) | opcional |
| monto | DECIMAL(10,2) | obligatorio |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Pago`, `Multa` (opcional), `CargoAgua` (opcional) y
`AccionAgua` (opcional).

**Reglas**

- Si el tipo es `multa`, debe indicar `multa_id`.
- Si el tipo es `agua`, debe indicar `cargo_agua_id`.
- El monto aplicado a una multa no puede superar su saldo pendiente.
- El monto aplicado a un cargo de agua no puede superar su saldo pendiente.
- La suma de los detalles es igual al monto total del pago.
- Un pago puede mezclar detalles de distinto tipo.

**Operaciones**

1. Agregar un detalle al pago.
2. Consultar los detalles de un pago.
3. Recalcular el monto total del pago.

### 2.24 LecturaAgua — `lecturas_agua`

Lectura mensual del medidor de una acción de agua.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| medidor_id | BIGINT UNSIGNED | FK → medidores |
| gestion_id | BIGINT UNSIGNED | FK → gestiones |
| periodo | VARCHAR(255) | mensual (ej. "2026-10") |
| lectura_anterior | DECIMAL(10,2) | obligatorio |
| lectura_actual | DECIMAL(10,2) | obligatorio |
| consumo | DECIMAL(10,2) | obligatorio |
| fecha_lectura | DATE | obligatorio |
| lector_id | BIGINT UNSIGNED | FK → users |
| estado | VARCHAR(255) | registrada, estimada, anulada |
| observacion | TEXT | opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Medidor`, `Gestion` y `User` (lector); tiene un
`CargoAgua`.

**Reglas**

- Solo puede existir una lectura por medidor y periodo.
- Normalmente el consumo se calcula como `lectura_actual - lectura_anterior`.
- Si el medidor no se puede leer, el lector ingresa manualmente el consumo y las
  lecturas, y la lectura se marca como `estimada`.
- La lectura puede anularse, lo que anula su cargo asociado.

**Operaciones**

1. Registrar lectura mensual.
2. Registrar lectura estimada manualmente.
3. Calcular el consumo.
4. Editar lectura.
5. Anular lectura.
6. Listar lecturas por medidor, periodo, lector o estado.
7. Consultar el historial de lecturas de un medidor.

### 2.25 TarifaAgua — `tarifas_agua`

Tarifa definida por la OTB para el cobro del agua.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| nombre | VARCHAR(255) | obligatorio |
| descripcion | TEXT | opcional |
| precio_m3 | DECIMAL(10,2) | obligatorio |
| estado | BOOLEAN | activa/inactiva |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** tiene muchas `AccionAgua` y muchos `CargoAgua`.

**Reglas**

- El precio por m³ no puede ser negativo.
- Se soportan varias tarifas; cada acción de agua puede tener una asignada.
- El cargo de agua guarda el precio aplicado como historial.

**Operaciones**

1. Registrar tarifa.
2. Editar tarifa.
3. Activar/desactivar tarifa.
4. Listar tarifas.

### 2.26 CargoAgua — `cargos_agua`

Deuda generada por el consumo de agua de un periodo.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| lectura_id | BIGINT UNSIGNED | FK → lecturas_agua |
| accion_id | BIGINT UNSIGNED | FK → acciones_agua |
| socio_id | BIGINT UNSIGNED | FK → socios |
| gestion_id | BIGINT UNSIGNED | FK → gestiones |
| tarifa_agua_id | BIGINT UNSIGNED | FK → tarifas_agua |
| periodo | VARCHAR(255) | obligatorio |
| consumo | DECIMAL(10,2) | obligatorio |
| precio_m3_aplicado | DECIMAL(10,2) | obligatorio |
| monto | DECIMAL(10,2) | obligatorio |
| estado | VARCHAR(255) | pendiente, parcial, pagada, anulada |
| fecha_emision | DATE | obligatorio |
| fecha_vencimiento | DATE | obligatorio |
| observacion | TEXT | opcional |
| motivo_anulacion | TEXT | opcional |
| fecha_anulacion | DATE | opcional |
| anulada_por | BIGINT UNSIGNED | FK → users, opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `LecturaAgua`, `AccionAgua`, `Socio`, `Gestion` y
`TarifaAgua`; tiene muchos `PagoDetalle`.

**Reglas**

- Se genera automáticamente al registrar la lectura.
- El monto se calcula como `consumo × precio_m3_aplicado`.
- Una lectura genera un solo cargo.
- Una deuda anulada requiere justificación y autorización (RN-003).
- El pago parcial deja el cargo en estado `parcial`.

**Operaciones**

1. Generar el cargo automáticamente desde la lectura.
2. Consultar cargos por socio, acción, periodo o estado.
3. Consultar el saldo de agua de un socio.
4. Listar cargos vencidos.
5. Anular cargo con justificación y autorización.
6. Recalcular el cargo si cambia la lectura.

### 2.27 CategoriaIngreso — `categorias_ingreso`

Catálogo de categorías para clasificar los ingresos de la OTB.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| nombre | VARCHAR(255) | único |
| descripcion | TEXT | opcional |
| es_sistema | BOOLEAN | categoría usada por ingresos automáticos |
| estado | BOOLEAN | activa/inactiva |
| created_at / updated_at | TIMESTAMP | |

**Catálogo inicial**

| Categoría | ¿Sistema? |
| --- | --- |
| Pago de socio | Sí |
| Donación | No |
| Aporte extraordinario | No |
| Otro ingreso | No |

**Relaciones:** tiene muchos `Ingreso`.

**Reglas**

- El nombre de la categoría es único.
- Las categorías de sistema no se pueden eliminar ni desactivar.
- Los ingresos automáticos usan únicamente la categoría de sistema
  "Pago de socio".
- Los ingresos manuales pueden usar cualquier categoría activa.

**Operaciones**

1. Registrar categoría.
2. Editar categoría.
3. Activar/desactivar categoría.
4. Listar categorías.

### 2.28 Ingreso — `ingresos`

Registro de las entradas de dinero a la caja de la OTB. Un ingreso puede
originarse automáticamente desde un pago o registrarse manualmente.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| gestion_id | BIGINT UNSIGNED | FK → gestiones |
| categoria_ingreso_id | BIGINT UNSIGNED | FK → categorias_ingreso |
| socio_id | BIGINT UNSIGNED | FK → socios, opcional |
| pago_id | BIGINT UNSIGNED | FK → pagos, opcional, único |
| origen | VARCHAR(255) | automatico / manual |
| concepto | VARCHAR(255) | obligatorio |
| fecha | DATE | obligatorio |
| monto | DECIMAL(10,2) | obligatorio |
| metodo_pago | VARCHAR(255) | efectivo / QR |
| numero_comprobante | VARCHAR(255) | único, generado por el sistema |
| estado | VARCHAR(255) | registrado, anulado |
| observacion | TEXT | opcional |
| motivo_anulacion | TEXT | opcional |
| fecha_anulacion | DATE | opcional |
| anulado_por | BIGINT UNSIGNED | FK → users, opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Gestion` y `CategoriaIngreso`; puede pertenecer
opcionalmente a un `Socio` y a un `Pago`.

**Reglas**

- El monto debe ser mayor que cero.
- El comprobante es obligatorio y único; lo genera el sistema.
- Un pago genera exactamente un ingreso, de origen `automatico`, con la categoría
  de sistema "Pago de socio".
- El ingreso automático copia del pago el socio, el monto, el método de pago y el
  número de comprobante.
- El ingreso automático no se edita manualmente; solo se anula al anular su pago.
- Un ingreso manual en estado `registrado` puede editarse.
- Un ingreso anulado no se puede editar.
- La anulación manual requiere justificación y autorización (RN-003).
- Todo ingreso queda asociado a la gestión correspondiente.

**Operaciones**

1. Registrar ingreso manual.
2. Generar automáticamente el ingreso al registrar un pago.
3. Editar ingreso manual en estado `registrado`.
4. Anular ingreso manual con justificación y autorización.
5. Anular automáticamente el ingreso al anular su pago.
6. Consultar ingresos por socio, pago, categoría, fecha, método o estado.
7. Listar ingresos por gestión.
8. Consultar el comprobante de un ingreso.

### 2.29 CategoriaEgreso — `categorias_egreso`

Catálogo de categorías para clasificar las salidas de dinero de la OTB.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| nombre | VARCHAR(255) | único |
| descripcion | TEXT | opcional |
| estado | BOOLEAN | activa/inactiva |
| created_at / updated_at | TIMESTAMP | |

**Catálogo inicial**

| Categoría |
| --- |
| Sueldo de directiva |
| Mantenimiento |
| Materiales |
| Servicios básicos |
| Actividades |
| Otros |

**Relaciones:** tiene muchos `Egreso`.

**Reglas**

- El nombre de la categoría es único.
- Solo pueden usarse categorías activas al registrar un egreso.
- Una categoría con egresos asociados no se elimina; se desactiva.

**Operaciones**

1. Registrar categoría.
2. Editar categoría.
3. Activar/desactivar categoría.
4. Listar categorías.

### 2.30 Egreso — `egresos`

Registro de las salidas de dinero de la caja de la OTB. Corresponde a gastos,
compras, servicios y otros pagos autorizados.

| Campo | Tipo | Restricción |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK |
| gestion_id | BIGINT UNSIGNED | FK → gestiones |
| categoria_egreso_id | BIGINT UNSIGNED | FK → categorias_egreso |
| beneficiario | VARCHAR(255) | obligatorio |
| concepto | VARCHAR(255) | obligatorio |
| fecha | DATE | obligatorio |
| monto | DECIMAL(10,2) | obligatorio |
| metodo_pago | VARCHAR(255) | efectivo / QR |
| numero_comprobante | VARCHAR(255) | único, generado por el sistema |
| estado | VARCHAR(255) | registrado, anulado |
| observacion | TEXT | opcional |
| motivo_anulacion | TEXT | opcional |
| fecha_anulacion | DATE | opcional |
| anulado_por | BIGINT UNSIGNED | FK → users, opcional |
| created_at / updated_at | TIMESTAMP | |

**Relaciones:** pertenece a `Gestion` y `CategoriaEgreso`; puede pertenecer
opcionalmente a un `User` (quien anula).

**Reglas**

- El monto debe ser mayor que cero.
- El comprobante es obligatorio y único; lo genera el sistema.
- No puede registrarse un egreso sin beneficiario y concepto.
- Todo egreso es de origen manual.
- Un egreso en estado `registrado` puede editarse.
- Un egreso anulado no se puede editar.
- La anulación requiere justificación y autorización (RN-003).
- Todo egreso queda asociado a la gestión correspondiente.
- El egreso descuenta de la caja; no puede dejar un saldo negativo sin
  autorización de la política financiera.

**Operaciones**

1. Registrar egreso manual.
2. Editar egreso en estado `registrado`.
3. Anular egreso con justificación y autorización.
4. Consultar egresos por categoría, fecha, beneficiario, método o estado.
5. Listar egresos por gestión.
6. Consultar el comprobante de un egreso.

## 3. Reglas de negocio

- **RN-001** Antes de cualquier cambio de acción o titularidad, el socio anterior
  debe tener **todas sus deudas saldadas (pagadas) o anuladas**. No se permite
  realizar la transferencia mientras exista deuda pendiente.
- **RN-002** Se consideran deudas: multas, pago de agua y cuotas por diferentes
  motivos.
- **RN-003** La anulación de una deuda requiere justificación y autorización de un
  administrador, y debe quedar registrada en el historial.
- **RN-004** Todo pago registrado genera exactamente un ingreso automático por su
  monto total, y se anula únicamente al anular el pago que lo originó.

## 4. Validaciones de aplicación

> MySQL no maneja índices únicos parciales, por lo que se validan en la aplicación:

- Un socio no puede tener dos acciones vigentes (titularidad con `fecha_fin = null`).
- Una acción no puede tener dos titulares vigentes.
- Una acción no puede tener dos medidores vigentes (`fecha_retiro = null`).
- Una persona no puede tener dos cargos vigentes.
- Un socio no puede tener dos asistencias en el mismo control.
- Una actividad no puede tener dos controles con el mismo número.
- No puede haber dos multas automáticas del mismo tipo para el mismo socio y
  actividad.
- La suma de `multa_detalles` debe ser igual al monto de la `multa`.
- La suma de `pago_detalles` debe ser igual al `monto_total` del pago.
- El monto aplicado a una multa no puede superar su saldo pendiente.
- El monto aplicado a un cargo de agua no puede superar su saldo pendiente.
- Un pago genera un solo ingreso (`pago_id` único).
- No pueden existir dos ingresos con el mismo `numero_comprobante`.
- El monto del ingreso automático debe coincidir con el `monto_total` del pago.
- Un ingreso automático solo se anula al anular su pago.
- No pueden existir dos egresos con el mismo `numero_comprobante`.
- Un egreso no puede dejar el saldo de caja en negativo sin autorización de la
  política financiera.
- Solo puede existir una lectura por medidor y periodo.
- Una lectura genera un solo cargo de agua.

## 5. Reportes

Los reportes son consultas de solo lectura que consolidan la información de los
módulos. No crean ni modifican registros.

**Reglas generales**

- Todo reporte se filtra por gestión; si no se indica, se usa la gestión activa.
- Los montos se expresan con dos decimales en la moneda de la OTB.
- Los reportes pueden exportarse a PDF y Excel.
- Cada reporte respeta los permisos del rol del usuario (sección 2.8).
- Los reportes de solo lectura no permiten editar ni anular registros.
- El saldo de caja se calcula como la suma de ingresos `registrado` menos la suma
  de egresos `registrado` (los anulados no afectan el saldo).
- Los usuarios con rol Socio solo pueden consultar sus propios reportes.

### 5.1 Reportes financieros

| Reporte | Descripción | Filtros |
| --- | --- | --- |
| Ingresos por período | Lista de ingresos registrados con su categoría y origen | Gestión, fecha, categoría, método, origen, socio |
| Egresos por período | Lista de egresos registrados con su categoría y beneficiario | Gestión, fecha, categoría, beneficiario, método |
| Flujo de caja | Comparación mensual de ingresos y egresos con saldo del período | Gestión, rango de fechas |
| Saldo de caja | Acumulado de ingresos menos egresos a la fecha de corte | Gestión, fecha de corte |
| Movimientos anulados | Ingresos y egresos anulados con motivo, autorizante y fecha | Gestión, tipo, rango de fechas |
| Ingresos por origen | Total de ingresos automáticos y manuales | Gestión, rango de fechas |

### 5.2 Reportes de agua

| Reporte | Descripción | Filtros |
| --- | --- | --- |
| Consumo por período | Consumo registrado por medidor y acción de agua | Gestión, periodo, acción, socio |
| Cargos de agua emitidos | Cargos generados con su estado y monto | Gestión, periodo, estado, acción |
| Cargos de agua vencidos | Cargos pendientes o parciales con fecha de vencimiento pasada | Gestión, fecha de corte |
| Recaudación de agua | Pagos aplicados a cargos de agua | Gestión, periodo, socio |
| Saldo de agua por socio | Deuda pendiente de agua por socio | Gestión, socio |
| Historial de lecturas | Lecturas de un medidor con consumo y estado | Medidor, periodo, estado |

### 5.3 Reportes de multas y pagos

| Reporte | Descripción | Filtros |
| --- | --- | --- |
| Multas por período | Multas generadas agrupadas por tipo y estado | Gestión, rango de fechas, tipo, estado |
| Multas pendientes por socio | Saldo pendiente de multas por socio | Gestión, socio |
| Multas anuladas | Multas anuladas con motivo y autorizante | Gestión, rango de fechas |
| Pagos por período | Pagos registrados con monto, método y comprobante | Gestión, rango de fechas, método, socio |
| Detalle de pagos | Conceptos cubiertos por cada pago | Gestión, pago, socio |
| Saldo pendiente del socio | Total adeudado por multas y cargos de agua | Gestión, socio |

### 5.4 Reportes de socios y asistencia

| Reporte | Descripción | Filtros |
| --- | --- | --- |
| Padrón de socios | Lista de socios con estado y datos de contacto | Gestión, estado, búsqueda por CI o nombre |
| Estado de cuenta del socio | Multas, cargos de agua y pagos del socio | Gestión, socio |
| Asistencia por actividad | Asistencias por control y estado | Gestión, actividad, control |
| Asistencia por socio | Historial de asistencia de un socio | Gestión, socio, rango de fechas |
| Atrasos e inasistencias | Registros que generaron multas automáticas | Gestión, actividad, tipo de multa |
| Movimientos de acciones | Historial de titularidad y cambios de medidor | Gestión, acción, socio |

### 5.5 Reporte consolidado de gestión

Resumen de una gestión con los totales de socios activos, consumo y cargos de
agua, multas generadas y anuladas, pagos registrados, ingresos, egresos y saldo
de caja. Se filtra por gestión y muestra comparativos contra la gestión anterior.

**Operaciones**

1. Generar un reporte con los filtros indicados.
2. Exportar el reporte a PDF o Excel.
3. Consultar el saldo de caja y el estado de cuenta de un socio.
4. Comparar totales entre gestiones.
