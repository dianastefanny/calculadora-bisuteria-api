{{--
    Política de privacidad pública de la app (ruta /privacidad). Es la URL
    que se registra en Google Play. El responsable y el correo de contacto
    salen de PRIVACY_OWNER y CONTACT_EMAIL en el .env, para que los defina
    quien publique la app.
--}}
@php($owner = config('app.privacy_owner') ?: '[nombre del responsable]')
@php($contact = config('app.contact_email') ?: '[correo de contacto]')
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Política de privacidad · Cuenta Cuentas</title>
    <style>
        :root { --navy: #0d2b4e; --green: #1f9d6c; --text: #333; --muted: #666; --bg: #f5f7fa; --card: #fff; }
        @media (prefers-color-scheme: dark) {
            :root { --navy: #e6edf5; --text: #d6dde6; --muted: #9aa7b6; --bg: #0b1a2c; --card: #10243b; }
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--text); font-family: Arial, Helvetica, sans-serif; line-height: 1.6; }
        main { max-width: 760px; margin: 0 auto; padding: 32px 16px 48px; }
        article { background: var(--card); border-radius: 12px; padding: 28px 24px; }
        h1 { color: var(--navy); font-size: 1.7rem; margin: 0 0 4px; }
        h2 { color: var(--navy); font-size: 1.15rem; margin: 28px 0 8px; }
        .updated { color: var(--muted); font-size: 0.9rem; margin: 0 0 20px; }
        ul { padding-left: 22px; }
        li { margin-bottom: 4px; }
        a { color: var(--green); }
    </style>
</head>
<body>
<main>
<article>
    <h1>Política de privacidad de Cuenta Cuentas</h1>
    <p class="updated">Última actualización: 27 de noviembre de 2026</p>

    <p>Cuenta Cuentas es una aplicación para calcular el costo y el precio de venta de piezas de bisutería. Esta política explica qué datos recoge la app, para qué los usa, cuánto tiempo los guarda y qué derechos tienes sobre ellos, de acuerdo con la Ley 1581 de 2012 de Colombia y sus normas reglamentarias.</p>

    <h2>1. Responsable del tratamiento</h2>
    <ul>
        <li><strong>Responsable:</strong> {{ $owner }}</li>
        <li><strong>Correo de contacto:</strong> <a href="mailto:{{ $contact }}">{{ $contact }}</a></li>
        <li><strong>País:</strong> Colombia</li>
    </ul>

    <h2>2. Datos que recogemos</h2>
    <p><strong>Datos de tu cuenta</strong>, que nos das al registrarte o al editar tu perfil:</p>
    <ul>
        <li>Nombre y apellido</li>
        <li>Correo electrónico</li>
        <li>Teléfono (opcional)</li>
        <li>Contraseña, que se guarda cifrada (con un algoritmo de hash); nadie, ni siquiera quien administra la app, puede leerla</li>
    </ul>
    <p><strong>Datos de tu negocio</strong>, que registras al usar la app:</p>
    <ul>
        <li>Materiales, empaques y categorías, con sus costos y cantidades</li>
        <li>Diseños, con su receta de materiales, su referencia y su foto si decides agregarla</li>
        <li>Costos indirectos, prestaciones, salario de referencia, horas productivas y margen de ganancia</li>
        <li>Cotizaciones y ventas registradas</li>
    </ul>
    <p><strong>Fotos.</strong> Si agregas una foto a un diseño, la app te pide permiso para usar la cámara o la galería. Solo se sube la foto que eliges para ese diseño; la app no accede a tus otras fotos. No se usa el micrófono.</p>
    <p><strong>Datos técnicos.</strong> El servidor puede registrar la dirección IP y la fecha de cada petición para funcionar y detectar errores o abusos (por ejemplo, para limitar los intentos de inicio de sesión).</p>
    <p><strong>Lo que no recogemos:</strong> ubicación, contactos, identificadores publicitarios ni datos de pago. La app no incluye publicidad ni herramientas de análisis o seguimiento de terceros.</p>

    <h2>3. Para qué usamos tus datos</h2>
    <ul>
        <li>Crear tu cuenta y permitirte iniciar sesión.</li>
        <li>Guardar tu información para que puedas consultarla desde la app.</li>
        <li>Hacer los cálculos de costos y precios de tus piezas.</li>
        <li>Enviarte el código para recuperar tu contraseña cuando lo solicites.</li>
        <li>Proteger la app contra accesos no autorizados.</li>
    </ul>
    <p>No vendemos, alquilamos ni compartimos tus datos con terceros para fines comerciales.</p>

    <h2>4. Con quién se comparten</h2>
    <ul>
        <li><strong>Proveedor del servidor y del correo:</strong> los datos se guardan en el servidor donde funciona la app, y los correos de recuperación de contraseña se envían por medio de un servicio de correo. Estos proveedores solo procesan los datos para prestar ese servicio.</li>
        <li><strong>Autoridades:</strong> solo si una ley u orden judicial lo exige.</li>
        <li><strong>Cotizaciones compartidas:</strong> cuando usas la opción de compartir una cotización, tú decides a quién y por qué aplicación enviarla. La imagen incluye la foto del diseño, los materiales y el precio, pero no tus costos internos.</li>
    </ul>

    <h2>5. Cuánto tiempo los guardamos</h2>
    <ul>
        <li>Las <strong>cotizaciones</strong> se borran automáticamente a los 30 días de creadas.</li>
        <li>Los <strong>códigos de recuperación de contraseña</strong> vencen a los 15 minutos.</li>
        <li>El <strong>resto de la información</strong> se guarda mientras tu cuenta exista. Al eliminar tu cuenta se borran todos tus datos y fotos.</li>
    </ul>

    <h2>6. Seguridad</h2>
    <p>Cada usuario solo puede ver y modificar su propia información. Las contraseñas se guardan cifradas, la sesión se protege con un token almacenado de forma segura en tu dispositivo y el servidor limita los intentos repetidos de inicio de sesión y de recuperación de contraseña. Ningún sistema es completamente seguro, pero aplicamos medidas razonables para proteger tus datos.</p>

    <h2>7. Tus derechos</h2>
    <p>Como titular de tus datos puedes:</p>
    <ul>
        <li>Conocer, actualizar y corregir tus datos (puedes hacerlo desde <strong>Configuraciones</strong> en la app).</li>
        <li>Pedir prueba de la autorización que nos diste.</li>
        <li>Saber cómo se han usado tus datos.</li>
        <li>Revocar tu autorización y pedir que se eliminen tus datos.</li>
        <li>Presentar quejas ante la Superintendencia de Industria y Comercio (SIC).</li>
    </ul>

    <h2 id="eliminar-cuenta">8. Eliminar tu cuenta</h2>
    <p>Puedes eliminar tu cuenta y todos sus datos desde la app, en <strong>Configuraciones → Seguridad → Eliminar cuenta</strong>. Se te pedirá tu contraseña para confirmar. Se borran de inmediato y de forma definitiva tus datos personales, materiales, empaques, diseños con sus fotos, configuración, cotizaciones e historial.</p>
    <p>Si ya no tienes la app instalada, escribe a <a href="mailto:{{ $contact }}">{{ $contact }}</a> desde el correo con el que te registraste, pidiendo la eliminación de tu cuenta. La haremos en un plazo máximo de 15 días hábiles.</p>

    <h2>9. Menores de edad</h2>
    <p>La app está dirigida a personas mayores de 18 años y no recoge a sabiendas datos de menores. Si eres padre, madre o tutor y crees que un menor nos dio sus datos, escríbenos para eliminarlos.</p>

    <h2>10. Cambios a esta política</h2>
    <p>Si cambiamos esta política, publicaremos la nueva versión en esta misma página con su fecha de actualización. Si el cambio es importante, también te avisaremos dentro de la app.</p>

    <h2>11. Contacto</h2>
    <p>Para cualquier pregunta o solicitud sobre tus datos, escribe a <a href="mailto:{{ $contact }}">{{ $contact }}</a>.</p>
</article>
</main>
</body>
</html>
