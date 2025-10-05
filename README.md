# Práctica Formativa Obligatoria N°2

**Trabajo colaborativo con Docker, MySQL y PHP**

---

## Descripción

Este proyecto consiste en levantar un entorno con **Docker** que incluye:

* Una base de datos **MySQL**.
* Una aplicación web en **PHP + Apache**, que consulta registros de la base y los muestra en un navegador.

Se trabaja de forma colaborativa utilizando **Docker Hub** (para compartir imágenes) y **GitHub** (para el repositorio del código).

---

## Estructura del proyecto

```
practica2/
├─ docker-compose.yml
├─ init.sql
└─ web/
   ├─ Dockerfile
   └─ index.php
```

* **docker-compose.yml** → define servicios `db` (MySQL) y `web` (PHP).
* **init.sql** → crea la tabla `items` y carga registros iniciales en la DB.
* **web/Dockerfile** → imagen de la aplicación web.
* **web/index.php** → código PHP que se conecta a MySQL y lista los registros.

---

## Requisitos previos

* [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado y corriendo.
* [MySQL Workbench](https://dev.mysql.com/downloads/workbench/) (opcional para administrar la DB).
* Acceso a Docker Hub y GitHub.

---

## Cómo ejecutar el proyecto

1. **Clonar el repositorio**:

   ```bash
   git clone https://github.com/tuusuario/practica2.git
   cd practica2
   ```

2. **Levantar los servicios con Docker Compose**:

   ```bash
   docker compose up --build -d
   ```

3. **Acceder a la aplicación**:
   Abrir en el navegador → [http://localhost:8080](http://localhost:8080)

4. **Conectar con MySQL** (opcional, usando Workbench o CLI):

   * Host: `127.0.0.1`
   * Puerto: `3306`
   * Usuario: `appuser`
   * Contraseña: `apppass`
   * Base de datos: `pract2`

---

## Base de datos

El archivo `init.sql` crea la base y carga datos iniciales:

```sql
USE pract2;
CREATE TABLE IF NOT EXISTS items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100),
  descripcion TEXT
);

INSERT INTO items (nombre, descripcion) VALUES
('Registro inicial','Creado automáticamente'),
('Ejemplo 2','Otro registro de prueba');
```

---

## Imágenes en Docker Hub

La imagen de la aplicación web está publicada en Docker Hub:

```
docker pull skuperman2/pract2-web:1.0
```

---

## Trabajo colaborativo

* **Docker Hub** → todos los integrantes tienen acceso como colaboradores para subir/descargar imágenes.
* **GitHub** → repositorio con Dockerfile, docker-compose, init.sql y código de la aplicación.
* **Roles sugeridos**:

  * Emira Toranzo: configuración Docker Hub.
  * Lourdes Núñez: desarrollo PHP/Dockerfile.
  * Sebastián Kuperman: integración docker-compose y GitHub.

---

## Comandos útiles

* Ver logs:

  ```bash
  docker logs -f pract2-web
  docker logs -f pract2-db
  ```

* Acceder a MySQL dentro del contenedor:

  ```bash
  docker exec -it pract2-db mysql -u root -p
  ```

* Detener servicios:

  ```bash
  docker compose down
  ```

---

**Autores**: Emira Toranzo, Lourdes Núñez, Sebastián Kuperman
