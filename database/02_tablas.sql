/*TABLAS PRINCIPALES (MAQUINA ANFITRION - BAUTISTA)

TABLA USUARIOS*/

CREATE TABLE usuarios (
    id_usuario INT IDENTITY(1,1) PRIMARY KEY,
    username NVARCHAR(50) NOT NULL UNIQUE,
    password_hash NVARCHAR(255) NOT NULL,
    rol NVARCHAR(20) NOT NULL CHECK (rol IN ('ADMIN','DOCENTE','ESTUDIANTE')),
    estado BIT NOT NULL DEFAULT 1,
    fecha_creacion DATETIME2 DEFAULT SYSDATETIME()
);

/*TABLA ESTUDIANTES*/

CREATE TABLE estudiantes (
    id_estudiante INT IDENTITY(1,1) PRIMARY KEY,
    cedula NVARCHAR(15) NOT NULL UNIQUE,
    nombres NVARCHAR(100) NOT NULL,
    apellidos NVARCHAR(100) NOT NULL,
    correo NVARCHAR(100),
    telefono NVARCHAR(20),
    estado BIT DEFAULT 1
);

/*TABLA DOCENTES*/
CREATE TABLE docentes (
    id_docente INT IDENTITY(1,1) PRIMARY KEY,
    cedula NVARCHAR(15) NOT NULL UNIQUE,
    nombres NVARCHAR(100) NOT NULL,
    apellidos NVARCHAR(100) NOT NULL,
    especialidad NVARCHAR(100),
    correo NVARCHAR(100),
    estado BIT DEFAULT 1
);

/*TABLA CARRERAS*/
CREATE TABLE carreras (
    id_carrera INT IDENTITY(1,1) PRIMARY KEY,
    nombre NVARCHAR(100) NOT NULL,
    duracion_semestres INT NOT NULL,
    estado BIT DEFAULT 1
);


/*TABLA MATRICULAS*/

CREATE TABLE matriculas (
    id_matricula INT IDENTITY(1,1) PRIMARY KEY,
    id_estudiante INT NOT NULL,
    id_carrera INT NOT NULL,
    periodo NVARCHAR(20) NOT NULL,
    fecha_matricula DATETIME2 DEFAULT SYSDATETIME(),

    CONSTRAINT fk_matricula_estudiante
        FOREIGN KEY (id_estudiante)
        REFERENCES estudiantes(id_estudiante),

    CONSTRAINT fk_matricula_carrera
        FOREIGN KEY (id_carrera)
        REFERENCES carreras(id_carrera)
);


/*TABLA AUDITORIA*/

CREATE TABLE auditoria (
    id_auditoria INT IDENTITY(1,1) PRIMARY KEY,
    fecha DATETIME2 DEFAULT SYSDATETIME(),
    usuario NVARCHAR(50),
    rol NVARCHAR(20),
    accion NVARCHAR(150),
    detalle NVARCHAR(500),
    modulo NVARCHAR(100),
    tabla_afectada NVARCHAR(100),
    id_registro INT,
    ip NVARCHAR(50)
);

SELECT * FROM usuarios;
SELECT * FROM estudiantes;
SELECT * FROM docentes;
SELECT * FROM carreras;
SELECT * FROM matriculas;
SELECT * FROM auditoria;


