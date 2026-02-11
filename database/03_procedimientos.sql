USE BD_Sistema_Academico;
GO
CREATE PROCEDURE sp_registrar_auditoria
    @usuario NVARCHAR(50),
    @rol NVARCHAR(20),
    @accion NVARCHAR(150),
    @detalle NVARCHAR(500),
    @modulo NVARCHAR(100),
    @tabla_afectada NVARCHAR(100),
    @id_registro INT,
    @ip NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO auditoria (
        usuario,
        rol,
        accion,
        detalle,
        modulo,
        tabla_afectada,
        id_registro,
        ip,
        fecha
    )
    VALUES (
        @usuario,
        @rol,
        @accion,
        @detalle,
        @modulo,
        @tabla_afectada,
        @id_registro,
        @ip,
        GETDATE()
    );
END;
GO
USE BD_Sistema_Academico;
GO
CREATE PROCEDURE sp_login
    @username NVARCHAR(50),
    @password_hash NVARCHAR(255),
    @ip NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @id_usuario INT;
    DECLARE @rol NVARCHAR(20);

    SELECT 
        @id_usuario = id_usuario,
        @rol = rol
    FROM usuarios
    WHERE username = @username
      AND password_hash = @password_hash
      AND estado = 1;

    IF @id_usuario IS NOT NULL
    BEGIN
        EXEC sp_registrar_auditoria
            @username,
            @rol,
            'Inicio de sesión',
            'El usuario inició sesión correctamente en el sistema',
            'Seguridad',
            'usuarios',
            @id_usuario,
            @ip;

        SELECT 
            1 AS resultado,
            @id_usuario AS id_usuario,
            @rol AS rol;
    END
    ELSE
    BEGIN
        SELECT 0 AS resultado;
    END
END;
GO
USE BD_Sistema_Academico;
GO

CREATE PROCEDURE sp_logout
    @username NVARCHAR(50),
    @rol NVARCHAR(20),
    @id_usuario INT,
    @ip NVARCHAR(50)
AS
BEGIN
    EXEC sp_registrar_auditoria
        @username,
        @rol,
        'Cierre de sesión',
        'El usuario cerró sesión del sistema',
        'Seguridad',
        'usuarios',
        @id_usuario,
        @ip;
END;
GO
USE BD_Sistema_Academico;
GO

CREATE PROCEDURE sp_crear_usuario
    @username NVARCHAR(50),
    @password_hash NVARCHAR(255),
    @rol NVARCHAR(20),
    @usuario_admin NVARCHAR(50),
    @ip NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @detalle NVARCHAR(500);

    BEGIN TRAN;

    BEGIN TRY

        INSERT INTO usuarios (
            username,
            password_hash,
            rol,
            estado
        )
        VALUES (
            @username,
            @password_hash,
            @rol,
            1
        );

        DECLARE @id_usuario INT = SCOPE_IDENTITY();

        -- concatenación 

        SET @detalle = 
            N'Se creó el usuario ' + @username +
            N' con rol ' + @rol;

        EXEC sp_registrar_auditoria
            @usuario_admin,
            'ADMIN',
            'Creación de usuario',
            @detalle,
            'Usuarios',
            'usuarios',
            @id_usuario,
            @ip;

        COMMIT;

    END TRY
    BEGIN CATCH
        ROLLBACK;

        THROW;
    END CATCH
END;
GO

USE BD_Sistema_Academico;
GO

CREATE PROCEDURE sp_crear_curso
    @nombre NVARCHAR(100),
    @descripcion NVARCHAR(255),
    @usuario_admin NVARCHAR(50),
    @ip NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @detalle NVARCHAR(500);

    BEGIN TRAN;

    BEGIN TRY

        INSERT INTO cursos (
            nombre,
            descripcion
        )
        VALUES (
            @nombre,
            @descripcion
        );

        DECLARE @id INT = SCOPE_IDENTITY();

        -- concatenacion correcta

        SET @detalle = 
            N'Se creó el curso ' + @nombre;

        EXEC sp_registrar_auditoria
            @usuario_admin,
            'ADMIN',
            'Creación de curso',
            @detalle,
            'Cursos',
            'cursos',
            @id,
            @ip;

        COMMIT;

    END TRY
    BEGIN CATCH
        ROLLBACK;
        THROW;
    END CATCH
END;
GO
USE BD_Sistema_Academico;
GO

CREATE PROCEDURE sp_asignar_curso_docente
    @id_docente INT,
    @id_curso INT,
    @usuario_admin NVARCHAR(50),
    @ip NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @detalle NVARCHAR(500);

    BEGIN TRAN;

    BEGIN TRY

        INSERT INTO docente_curso (
            id_docente,
            id_curso
        )
        VALUES (
            @id_docente,
            @id_curso
        );

        -- concatenación correcta
        SET @detalle =
            N'Se asignó el curso ID ' + CAST(@id_curso AS NVARCHAR(20)) +
            N' al docente ID ' + CAST(@id_docente AS NVARCHAR(20));

        EXEC sp_registrar_auditoria
            @usuario_admin,
            'ADMIN',
            'Asignación de curso',
            @detalle,
            'Cursos',
            'docente_curso',
            NULL,
            @ip;

        COMMIT;

    END TRY
    BEGIN CATCH
        ROLLBACK;
        THROW;
    END CATCH
END;
GO
USE BD_Sistema_Academico;
GO

CREATE PROCEDURE sp_matricular_estudiante
    @id_estudiante INT,
    @id_carrera INT,
    @periodo NVARCHAR(20),
    @usuario_admin NVARCHAR(50),
    @ip NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @detalle NVARCHAR(500);

    BEGIN TRAN;

    BEGIN TRY

        INSERT INTO matriculas (
            id_estudiante,
            id_carrera,
            periodo,
            fecha_matricula
        )
        VALUES (
            @id_estudiante,
            @id_carrera,
            @periodo,
            GETDATE()
        );

        DECLARE @id_matricula INT = SCOPE_IDENTITY();

        SET @detalle =
            N'Estudiante ID ' + CAST(@id_estudiante AS NVARCHAR(20)) +
            N' matriculado en el periodo ' + @periodo;

        EXEC sp_registrar_auditoria
            @usuario_admin,
            'ADMIN',
            'Matrícula de estudiante',
            @detalle,
            'Matrículas',
            'matriculas',
            @id_matricula,
            @ip;

        COMMIT;

    END TRY
    BEGIN CATCH
        ROLLBACK;
        THROW;
    END CATCH
END;
GO
USE BD_Sistema_Academico;
GO

CREATE PROCEDURE sp_registrar_calificacion
    @id_estudiante INT,
    @id_curso INT,
    @nota DECIMAL(5,2),
    @usuario_docente NVARCHAR(50),
    @ip NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @detalle NVARCHAR(500);

    BEGIN TRAN;

    BEGIN TRY

        INSERT INTO calificaciones (
            id_estudiante,
            id_curso,
            nota,
            fecha
        )
        VALUES (
            @id_estudiante,
            @id_curso,
            @nota,
            GETDATE()
        );

        DECLARE @id INT = SCOPE_IDENTITY();

        SET @detalle =
            N'Se registró la nota ' + CAST(@nota AS NVARCHAR(20)) +
            N' al estudiante ID ' + CAST(@id_estudiante AS NVARCHAR(20)) +
            N' en el curso ID ' + CAST(@id_curso AS NVARCHAR(20));

        EXEC sp_registrar_auditoria
            @usuario_docente,
            'DOCENTE',
            'Registro de calificación',
            @detalle,
            'Calificaciones',
            'calificaciones',
            @id,
            @ip;

        COMMIT;

    END TRY
    BEGIN CATCH
        ROLLBACK;
        THROW;
    END CATCH
END;
GO

USE BD_Sistema_Academico;
GO
ALTER PROCEDURE sp_login
    @username NVARCHAR(50),
    @password_hash NVARCHAR(255),
    @ip NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @id_usuario INT;
    DECLARE @rol NVARCHAR(20);

    BEGIN TRAN;

    BEGIN TRY

        SELECT 
            @id_usuario = id_usuario,
            @rol = rol
        FROM usuarios
        WHERE username = @username
          AND password_hash = @password_hash
          AND estado = 1;

        IF @id_usuario IS NOT NULL
        BEGIN
            EXEC sp_registrar_auditoria
                @username,
                @rol,
                'Inicio de sesión',
                'El usuario inició sesión correctamente en el sistema',
                'Seguridad',
                'usuarios',
                @id_usuario,
                @ip;

            COMMIT;

            SELECT 
                1 AS resultado,
                @id_usuario AS id_usuario,
                @rol AS rol,
                (SELECT id_estudiante FROM usuarios WHERE id_usuario = @id_usuario) AS id_estudiante,
                (SELECT id_docente FROM usuarios WHERE id_usuario = @id_usuario) AS id_docente;
        END
        ELSE
        BEGIN
            EXEC sp_registrar_auditoria
                @username,
                'DESCONOCIDO',
                'Intento de inicio de sesión',
                'Credenciales incorrectas o usuario inactivo',
                'Seguridad',
                'usuarios',
                NULL,
                @ip;

            COMMIT;

            SELECT 0 AS resultado;
        END

    END TRY
    BEGIN CATCH
        ROLLBACK;
        THROW;
    END CATCH
END;
GO
USE BD_Sistema_Academico;
GO
ALTER PROCEDURE sp_logout
    @username NVARCHAR(50),
    @rol NVARCHAR(20),
    @id_usuario INT,
    @ip NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    BEGIN TRAN;

    BEGIN TRY

        EXEC sp_registrar_auditoria
            @username,
            @rol,
            'Cierre de sesión',
            'El usuario cerró sesión del sistema',
            'Seguridad',
            'usuarios',
            @id_usuario,
            @ip;

        COMMIT;

    END TRY
    BEGIN CATCH
        ROLLBACK;
        THROW;
    END CATCH
END;
GO
USE BD_Sistema_Academico;
GO
CREATE PROCEDURE sp_ver_auditoria
    @usuario NVARCHAR(50) = NULL,
    @modulo NVARCHAR(100) = NULL,
    @fecha_desde DATE = NULL,
    @fecha_hasta DATE = NULL
AS
BEGIN
    SELECT
        id_auditoria,
        usuario,
        rol,
        accion,
        detalle,
        modulo,
        tabla_afectada,
        id_registro,
        ip,
        fecha
    FROM auditoria
    WHERE
        (@usuario IS NULL OR usuario = @usuario)
        AND (@modulo IS NULL OR modulo = @modulo)
        AND (@fecha_desde IS NULL OR fecha >= @fecha_desde)
        AND (@fecha_hasta IS NULL OR fecha <= @fecha_hasta)
    ORDER BY fecha DESC;
END;
GO
